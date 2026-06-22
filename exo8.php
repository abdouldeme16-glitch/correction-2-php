<?php

$produits = ["Ordinateur", "Téléphone", "Imprimante"];

echo "<form method='get'>
<input type='text' name='recherche'>
<button type='submit'>Rechercher</button>
</form>";

echo "Liste des produits";

echo "<table border='1'>
<tr>
    <th>Produit</th>
</tr>";

foreach($produits as $produit)
{
    echo "<tr>
            <td>$produit</td>
          </tr>";
}

echo "</table>";

if(isset($_GET['recherche']))
{
    $recherche = $_GET['recherche'];

    if(in_array($recherche, $produits))
    {
        echo "<p>Produit trouvé</p>";
    }
    else
    {
        echo "<p>Produit introuvable</p>";
    }
}
?>