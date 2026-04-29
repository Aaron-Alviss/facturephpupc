<?php
require_once(__DIR__ . '/../config/config.php');
require_once(__DIR__ . '/fonctions-produits.php');

function lireFactures() {
    if (!file_exists(FICHIER_FACTURES)) return [];
    return json_decode(file_get_contents(FICHIER_FACTURES), true) ?? [];
}

function enregistrerFactures($factures) {
    file_put_contents(FICHIER_FACTURES, json_encode($factures, JSON_PRETTY_PRINT));
}

function genererIDFacture() {
    return "FAC-" . date("Ymd-His");
}

function calculerTotal($articles) {
    $total_ht = 0;

    foreach ($articles as $a) {
        $total_ht += $a['sous_total_ht'];
    }

    $tva = $total_ht * TVA;
    $ttc = $total_ht + $tva;

    return [
        "total_ht" => $total_ht,
        "tva" => $tva,
        "total_ttc" => $ttc
    ];
}
?>