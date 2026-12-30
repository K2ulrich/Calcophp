<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableaux</title>
    <style>
        table { border-collapse: collapse; width: 50%; margin: 20px 0; }
        th, td { border: 1px solid black; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Liste de fruits (tableau indexé)</h2>
    <ul>
    <?php
    // Création d'un tableau indexé avec 5 fruits
    $fruits = array("Pomme", "Banane", "Orange", "Fraise", "Kiwi");
    // Ou syntaxe courte : $fruits = ["Pomme", "Banane", "Orange", "Fraise", "Kiwi"];
    
    // Parcours avec boucle for
    $nombre_fruits = count($fruits);  // Compte le nombre d'éléments
    
    for ($i = 0; $i < $nombre_fruits; $i++) {
        echo "<li>" . $fruits[$i] . "</li>";
    }
    ?>
    </ul>
    
    <h2>Capitales (tableau associatif)</h2>
    <table>
        <tr>
            <th>Pays</th>
            <th>Capitale</th>
        </tr>
    <?php
    // Création d'un tableau associatif pays => capitale
    $capitales = array(
        "France" => "Paris",
        "Allemagne" => "Berlin",
        "Espagne" => "Madrid"
    );
    // Ou syntaxe courte : $capitales = ["France" => "Paris", ...];
    
    // Parcours avec foreach
    foreach ($capitales as $pays => $capitale) {
        echo "<tr>";
        echo "<td>$pays</td>";
        echo "<td>$capitale</td>";
        echo "</tr>";
    }
    ?>
    </table>
</body>
</html>