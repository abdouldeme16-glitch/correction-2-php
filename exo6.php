<?php
$produits = [
    ["nom" => "PC Portable", "prix" => 500000],
    ["nom" => "Téléphone", "prix" => 200000]
];
?>

<!DOCTYPE html>
<html>
<head>
</head>
<body>

<table border="1">
    <tr>
        <th>Nom</th>
        <th>Prix HT</th>
        <th>Prix TTC</th>
    </tr>

    <?php foreach($produits as $p){ ?>
    <tr>
        <td><?= $p['nom'] ?></td>
        <td><?= $p['prix'] ?></td>
        <td><?= $p['prix'] * 1.18 ?></td>
    </tr>
    <?php } ?>

</table>

</body>
</html>