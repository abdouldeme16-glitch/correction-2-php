<?php

$employes = [
    ["nom" => "Ali", "poste" => "Développeur", "salaire" => 500000],
    ["nom" => "Fatou", "poste" => "Comptable", "salaire" => 350000],
    ["nom" => "Moussa", "poste" => "Technicien", "salaire" => 400000],
    ["nom" => "Awa", "poste" => "Manager", "salaire" => 700000]
];

$totalSalaire = 0;
$maxSalaire = 0;
$meilleurEmploye = "";

foreach ($employes as $employe) {
    $totalSalaire += $employe["salaire"];

    if ($employe["salaire"] > $maxSalaire) {
        $maxSalaire = $employe["salaire"];
        $meilleurEmploye = $employe["nom"];
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Liste des employés</title>
    <style>
        body{
            font-family: Arial, sans-serif;
        }

        table{
            border-collapse: collapse;
            width: 70%;
        }

        th, td{
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }

        th{
            background-color: #ddd;
        }
    </style>
</head>
<body>

    <h2>Liste des employés</h2>

    <table>
        <tr>
            <th>Nom</th>
            <th>Poste</th>
            <th>Salaire</th>
        </tr>

        <?php foreach($employes as $employe){ ?>
        <tr>
            <td><?= $employe["nom"] ?></td>
            <td><?= $employe["poste"] ?></td>
            <td><?= $employe["salaire"] ?> FCFA</td>
        </tr>
        <?php } ?>

    </table>

    <h3>Salaire total : <?= $totalSalaire ?> FCFA</h3>

    <h3>
        Employé ayant le salaire le plus élevé :
        <?= $meilleurEmploye ?> (<?= $maxSalaire ?> FCFA)
    </h3>

</body>
</html>