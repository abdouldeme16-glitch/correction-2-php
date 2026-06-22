<?php
$etudiants = [
    ["nom"=>"Ali", "note"=>15],
    ["nom"=>"Paul", "note"=>8],
    ["nom"=>"Awa", "note"=>16],
    ["nom"=>"Mariam", "note"=>9]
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
        <th>Note</th>
        <th>Statut</th>
    </tr>

    <?php foreach($etudiants as $e){ ?>
    <tr>
        <td><?= $e['nom'] ?></td>
        <td><?= $e['note'] ?></td>
        <td>
            <?= ($e['note'] >= 10) ? "Admis" : "Ajourné"; ?>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>