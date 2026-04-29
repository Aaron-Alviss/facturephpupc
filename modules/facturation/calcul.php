<?php
session_start();
require_once(__DIR__ . "/../../includes/fonctions-factures.php");

$articles = $_SESSION['facture'] ?? [];

if (empty($articles)) {
    echo "Aucune facture";
    exit;
}

$totaux = calculerTotal($articles);

$facture = [
    "id_facture" => genererIDFacture(),
    "date" => date("Y-m-d"),
    "heure" => date("H:i:s"),
    "caissier" => "admin",
    "articles" => $articles,
    "total_ht" => $totaux['total_ht'],
    "tva" => $totaux['tva'],
    "total_ttc" => $totaux['total_ttc']
];

$factures = lireFactures();
$factures[] = $facture;
enregistrerFactures($factures);

// vider session
unset($_SESSION['facture']);

// redirection
header("Location: afficher-facture.php?id=" . $facture['id_facture']);
exit;