<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Boucles</title>
</head>
<body>
    <h2>Nombres pairs de 2 à 20 (boucle for)</h2>
    <ul>
    <?php
    // Boucle for pour afficher les nombres pairs de 2 à 20
    // Initialisation à 2, condition <= 20, incrémentation de 2
    for ($i = 2; $i <= 20; $i += 2) {
        echo "<li>$i</li>";
    }
    ?>
    </ul>
    
    <h2>Table de multiplication de 5 (boucle while)</h2>
    <ul>
    <?php
    // Boucle while pour la table de multiplication de 5
    $multiplicateur = 1;  // Initialisation du compteur
    
    while ($multiplicateur <= 10) {
        $resultat = 5 * $multiplicateur;
        echo "<li>5 x $multiplicateur = $resultat</li>";
        $multiplicateur++;  // Incrémentation du compteur
    }
    ?>
    </ul>
</body>
</html>