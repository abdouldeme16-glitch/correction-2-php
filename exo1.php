<?php
$etudiants = ["Ali", "Fatou", "Moussa", "Awa"];

echo "<table border='1'>";
echo "<tr><th>Nom</th></tr>";

foreach ($etudiants as $etudiant) {
    echo "<tr><td>" . $etudiant . "</td></tr>";
}

echo "</table>";
?>