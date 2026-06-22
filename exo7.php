<?php
$clients = [
    ["nom" => "Ali", "telephone" => "770000000"],
    ["nom" => "Jean", "telephone" => "780000000"]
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
        <th>Téléphone</th>
        <th>Action</th>
    </tr>

    <?php foreach($clients as $c){ ?>
    <tr>
        <td><?= $c['nom'] ?></td>
        <td><?= $c['telephone'] ?></td>
        <td><button>Voir</button></td>
    </tr>
    <?php } ?>
</table>
</body>
</html>