<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Variables</title>
</head>
<body>
    <?php
    // Définition des trois variables
    $titre_du_site = "MonSuperSite";
    $annee_creation = 2020;
    $chiffre_affaires = 150000;
    
    // Affichage avec concaténation (point .)
    echo "<p>Bienvenue sur " . $titre_du_site . ", créé en " . $annee_creation . 
         ". Notre chiffre d'affaires est de " . $chiffre_affaires . " euros.</p>";
    
    // Affichage avec guillemets doubles (variables interprétées automatiquement)
    echo "<p>Bienvenue sur $titre_du_site, créé en $annee_creation. " .
         "Notre chiffre d'affaires est de $chiffre_affaires euros.</p>";
    ?>
</body>
</html>