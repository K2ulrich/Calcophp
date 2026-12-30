<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Conditions</title>
</head>
<body>
    <?php
    // Variable indiquant si l'utilisateur est connecté
    $utilisateur_connecte = false;
    
    // Nom de l'utilisateur
    $nom_utilisateur = "Marie";
    
    // Structure conditionnelle pour vérifier l'état de connexion
    if ($utilisateur_connecte) {
        // Si connecté : message personnalisé
        echo "<p>Bonjour, $nom_utilisateur ! Bienvenue sur votre espace.</p>";
    } else {
        // Si non connecté : message pour visiteur
        echo "<p>Bonjour, visiteur ! Veuillez vous connecter.</p>";
    }
    
    // Test avec utilisateur connecté (pour vérification)
    echo "<hr><p>--- Test avec utilisateur connecté ---</p>";
    $utilisateur_connecte = true;
    
    if ($utilisateur_connecte) {
        echo "<p>Bonjour, $nom_utilisateur ! Bienvenue sur votre espace.</p>";
    } else {
        echo "<p>Bonjour, visiteur ! Veuillez vous connecter.</p>";
    }
    ?>
</body>
</html>