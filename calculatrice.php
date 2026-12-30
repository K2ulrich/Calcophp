<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultat du calcul</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 50px auto; }
        .resultat { background: #d4edda; padding: 20px; border-radius: 8px; margin: 20px 0; }
        .erreur { background: #f8d7da; padding: 20px; border-radius: 8px; color: #721c24; }
        a { display: inline-block; margin-top: 20px; color: #007bff; }
    </style>
</head>
<body>
    <h1>Résultat</h1>
    
    <?php
    // Vérification que les données ont bien été envoyées via POST
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        
        // Récupération et sécurisation des données avec htmlspecialchars
        // Cette fonction convertit les caractères spéciaux en entités HTML pour éviter les attaques XSS
        $nombre1 = htmlspecialchars($_POST['nombre1']);
        $nombre2 = htmlspecialchars($_POST['nombre2']);
        $operation = htmlspecialchars($_POST['operation']);
        
        // Conversion en nombres flottants pour les calculs
        $num1 = floatval($nombre1);
        $num2 = floatval($nombre2);
        
        $resultat = null;
        $erreur = "";
        
        // Structure conditionnelle pour effectuer le calcul selon l'opération choisie
        switch ($operation) {
            case "+":
                $resultat = $num1 + $num2;
                $symbole = "+";
                break;
                
            case "-":
                $resultat = $num1 - $num2;
                $symbole = "-";
                break;
                
            case "*":
                $resultat = $num1 * $num2;
                $symbole = "×";
                break;
                
            case "/":
                // Vérification de la division par zéro
                if ($num2 == 0) {
                    $erreur = "Erreur : Impossible de diviser par zéro !";
                } else {
                    $resultat = $num1 / $num2;
                    $symbole = "÷";
                }
                break;
                
            default:
                $erreur = "Opération non reconnue.";
        }
        
        // Affichage du résultat ou de l'erreur
        if (!empty($erreur)) {
            echo "<div class='erreur'>$erreur</div>";
        } else {
            // Affichage avec htmlspecialchars pour les nombres saisis (sécurité)
            echo "<div class='resultat'>";
            echo "<p>Opération : " . htmlspecialchars($num1) . " $symbole " . htmlspecialchars($num2) . "</p>";
            echo "<h2>Résultat : " . number_format($resultat, 2) . "</h2>";
            echo "</div>";
        }
        
    } else {
        // Si accès direct sans formulaire
        echo "<div class='erreur'>Veuillez utiliser le formulaire pour effectuer un calcul.</div>";
    }
    ?>
    
    <a href="calculatrice.html">← Retour à la calculatrice</a>
</body>
</html>