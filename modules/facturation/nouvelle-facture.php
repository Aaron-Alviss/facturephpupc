<?php
session_start();

include("../../includes/header.php");
require_once(__DIR__ . "/../../includes/fonctions-produits.php");

// Initialiser la facture
if (!isset($_SESSION['facture'])) {
    $_SESSION['facture'] = [];
}

$message = "";

// Ajouter un produit
if (isset($_POST['ajouter'])) {

    $code = $_POST['code_barre'] ?? "";
    $quantite = (int)($_POST['quantite'] ?? 0);

    if (empty($code) || $quantite <= 0) {
        $message = "❌ Veuillez remplir correctement les champs";
    } else {

        $produit = trouverProduitParCode($code);

        if ($produit) {

            if ($quantite > $produit['quantite_stock']) {
                $message = "❌ Stock insuffisant";
            } else {

                $sous_total = $quantite * $produit['prix_unitaire_ht'];

                $_SESSION['facture'][] = [
                    "code_barre" => $code,
                    "nom" => $produit['nom'],
                    "prix_unitaire_ht" => $produit['prix_unitaire_ht'],
                    "quantite" => $quantite,
                    "sous_total_ht" => $sous_total
                ];

                $message = "✅ Produit ajouté";
            }

        } else {
            $message = "❌ Produit non trouvé";
        }
    }
}
?>

<h2>🛒 Nouvelle facture - City Market</h2>

<p><?= $message ?></p>

<!-- ZXing Scanner -->
<script src="https://unpkg.com/@zxing/library@latest"></script>

<script>
function startScanner() {
    const codeReader = new ZXing.BrowserBarcodeReader();

    codeReader.decodeFromVideoDevice(null, 'video', (result, err) => {
        if (result) {
            document.getElementById('code_barre').value = result.text;

            // Ajouter automatiquement
            document.getElementById('btnAjouter').click();

            codeReader.reset();
        }
    });
}
</script>

<h3>📷 Scanner code-barres</h3>

<video id="video" autoplay playsinline width="300"></video><br><br>

<button type="button" onclick="startScanner()">Démarrer le scanner</button>

<hr>

<!-- Formulaire -->
<form method="POST">
    Code barre :
    <input type="text" id="code_barre" name="code_barre" required><br><br>

    Quantité :
    <input type="number" name="quantite" required><br><br>

    <button id="btnAjouter" name="ajouter">Ajouter</button>
</form>

<hr>

<h3>🧾 Articles</h3>

<table border="1" cellpadding="5">
<tr>
    <th>Nom</th>
    <th>Prix</th>
    <th>Quantité</th>
    <th>Sous-total</th>
</tr>

<?php
$total = 0;
foreach ($_SESSION['facture'] as $a):
    $total += $a['sous_total_ht'];
?>
<tr>
    <td><?= $a['nom'] ?></td>
    <td><?= $a['prix_unitaire_ht'] ?> CDF</td>
    <td><?= $a['quantite'] ?></td>
    <td><?= $a['sous_total_ht'] ?> CDF</td>
</tr>
<?php endforeach; ?>

</table>

<br>

<p><strong>Total provisoire :</strong> <?= $total ?> CDF</p>

<form action="calcul.php" method="POST">
    <button type="submit">✅ Valider facture</button>
</form>

<?php include("../../includes/footer.php"); ?>

