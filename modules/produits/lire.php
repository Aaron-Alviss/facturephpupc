<?php
require_once(__DIR__ . "/../../includes/fonctions-produits.php");

if (isset($_GET['code'])) {
    $produit = trouverProduitParCode($_GET['code']);

    if ($produit) {
        echo json_encode($produit);
    } else {
        echo "Produit non trouvé";
    }
}
?>