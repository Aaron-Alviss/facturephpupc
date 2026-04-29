<?php
require_once(__DIR__ . '/../config/config.php');

function lireProduits() {
    if (!file_exists(FICHIER_PRODUITS)) return [];
    $data = file_get_contents(FICHIER_PRODUITS);
    return json_decode($data, true) ?? [];
}

function enregistrerProduits($produits) {
    file_put_contents(FICHIER_PRODUITS, json_encode($produits, JSON_PRETTY_PRINT));
}

function trouverProduitParCode($code) {
    $produits = lireProduits();
    foreach ($produits as $p) {
        if ($p['code_barre'] == $code) {
            return $p;
        }
    }
    return null;
}

function ajouterProduit($produit) {
    $produits = lireProduits();
    $produits[] = $produit;
    enregistrerProduits($produits);
}
?>