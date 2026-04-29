<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: /facture/login.php");
    exit();
}

include("includes/header.php");
?>

<style>
.container {
    width: 90%;
    margin: auto;
    padding: 20px;
    text-align: center;

    background-image: url("/facture/img/me.jpg");
    background-size: cover;
    background-position: center;
    min-height: 400px;
}

/* effet sombre */
.container::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
}

.container * {
    position: relative;
    z-index: 1;
}

.cards {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-top: 30px;
    flex-wrap: wrap;
}

.card {
    width: 220px;
    height: 120px;
    background: #2ecc71;
    color: white;
    line-height: 120px;
    border-radius: 10px;
    text-decoration: none;
    font-size: 18px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    transition: 0.3s;
}

h2 {
    color: white;
}

.card:hover {
    background: #27ae60;
    transform: scale(1.05);
}
</style>

<div class="container">

    <h2>Bienvenue sur 🛒 City Market</h2>

    <div class="cards">
        <a href="modules/produits/enregistrer.php" class="card">➕ Produit</a>
        <a href="modules/produits/liste.php" class="card">📦 Stock</a>
        <a href="modules/facturation/nouvelle-facture.php" class="card">🧾 Facture</a>
        <a href="/facture/logout.php">Déconnexion</a>
    </div>

</div>

<?php include("includes/footer.php"); ?>
