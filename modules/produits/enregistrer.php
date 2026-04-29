<?php
include("../../includes/header.php");
require_once(__DIR__ . "/../../includes/fonctions-produits.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $code = $_POST['code_barre'];
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $date = $_POST['date_expiration'];
    $quantite = $_POST['quantite'];

    if ($code && $nom && $prix > 0 && $quantite >= 0) {

        $existe = trouverProduitParCode($code);

        if ($existe) {
            $message = "❌ Produit déjà existant";
        } else {

            $produit = [
                "code_barre" => $code,
                "nom" => $nom,
                "prix_unitaire_ht" => (int)$prix,
                "date_expiration" => $date,
                "quantite_stock" => (int)$quantite,
                "date_enregistrement" => date("Y-m-d")
            ];

            ajouterProduit($produit);
            $message = "✅ Produit enregistré avec succès";
        }

    } else {
        $message = "❌ Champs invalides";
    }
}
?>

<style>
.form-container {
    width: 400px;
    margin: 40px auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    background-color: red;
}

.form-container h2 {
    text-align: center;
}

.form-container input {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 15px;
    border-radius: 5px;
    border: 1px solid #ccc;
}

.form-container button {
    width: 100%;
    padding: 10px;
    background: #2ecc71;
    color: white;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    cursor: pointer;
}

.form-container button:hover {
    background: #27ae60;
}

.message {
    text-align: center;
    font-weight: bold;
    margin-bottom: 15px;
}
</style>

<div class="form-container">

    <h2>📦 Enregistrer un produit</h2>

    <p class="message"><?php echo $message; ?></p>

    <form method="POST">
        Code barre:
        <input type="text" name="code_barre" required>

        Nom:
        <input type="text" name="nom" required>

        Prix:
        <input type="number" name="prix" required>

        Date expiration:
        <input type="date" name="date_expiration">

        Quantité:
        <input type="number" name="quantite" required>

        <button type="submit">✅ Enregistrer</button>
    </form>

</div>

<?php include("../../includes/footer.php"); ?>

