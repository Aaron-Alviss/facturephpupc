<?php
include("../../includes/header.php");
require_once(__DIR__ . "/../../includes/fonctions-factures.php");

$id = $_GET['id'] ?? "";

$factures = lireFactures();

$factureTrouvee = null;

foreach ($factures as $f) {
    if ($f['id_facture'] == $id) {
        $factureTrouvee = $f;
        break;
    }
}

if (!$factureTrouvee) {
    echo "Facture introuvable";
    exit;
}
?>

<h2>🛒 City Market</h2>
<h2>🧾 FACTURE</h2>

<h3>Facture : <?= $factureTrouvee['id_facture'] ?></h3>

<table border="1">
<tr>
    <th>Nom</th>
    <th>Prix</th>
    <th>Qté</th>
    <th>Total</th>
</tr>

<?php foreach ($factureTrouvee['articles'] as $a): ?>
<tr>
    <td><?= $a['nom'] ?></td>
    <td><?= $a['prix_unitaire_ht'] ?></td>
    <td><?= $a['quantite'] ?></td>
    <td><?= $a['sous_total_ht'] ?></td>
</tr>
<?php endforeach; ?>

</table>
<p><strong>Total HT :</strong> <?= $factureTrouvee['total_ht'] ?> CDF</p>
<p><strong>TVA :</strong> <?= $factureTrouvee['tva'] ?> CDF</p>
<p style="font-size:20px; color:green;">
    <strong>Total TTC : <?= $factureTrouvee['total_ttc'] ?> CDF</strong>
</p>
<?php include("../../includes/footer.php"); ?>