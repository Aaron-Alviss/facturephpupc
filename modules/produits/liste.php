<?php
include("../../includes/header.php");
require_once(__DIR__ . "/../../includes/fonctions-produits.php");

$produits = lireProduits();
?>

<h2>Liste des produits</h2>

<table border="1">
<tr>
    <th>Code</th>
    <th>Nom</th>
    <th>Prix</th>
    <th>Stock</th>
</tr>

<?php foreach ($produits as $p): ?>
<tr>
    <td><?php echo $p['code_barre']; ?></td>
    <td><?php echo $p['nom']; ?></td>
    <td><?php echo $p['prix_unitaire_ht']; ?> CDF</td>
    <td><?php echo $p['quantite_stock']; ?></td>
</tr>
<?php endforeach; ?>

</table>

<?php include("../../includes/footer.php"); ?>