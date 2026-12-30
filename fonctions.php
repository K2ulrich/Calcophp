<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fonctions</title>
</head>
<body>
    <?php
    /**
     * Fonction qui vérifie si un nombre est pair
     * @param int $nombre Le nombre à tester
     * @return bool true si pair, false si impair
     */
    function estPair($nombre) {
        // Un nombre est pair si le reste de la division par 2 est 0
        return ($nombre % 2 === 0);
    }
    
    /**
     * Fonction qui calcule la moyenne d'un tableau de notes
     * @param array $notes Tableau de notes numériques
     * @return float La moyenne des notes
     */
    function calculerMoyenne($notes) {
        $somme = array_sum($notes);      // Somme de toutes les notes
        $nombre_notes = count($notes);   // Nombre de notes
        
        // Protection contre division par zéro
        if ($nombre_notes === 0) {
            return 0;
        }
        
        return $somme / $nombre_notes;
    }
    ?>
    
    <h2>Test de la fonction estPair()</h2>
    <?php
    // Tests de la fonction estPair avec différents nombres
    $nombres_test = [4, 7, 10, 15, 22, 33];
    
    foreach ($nombres_test as $nombre) {
        $resultat = estPair($nombre) ? "pair" : "impair";
        echo "<p>Le nombre $nombre est $resultat.</p>";
    }
    ?>
    
    <h2>Test de la fonction calculerMoyenne()</h2>
    <?php
    // Test avec un tableau de notes
    $notes_eleve = array(15, 12, 18, 14, 16);
    $moyenne = calculerMoyenne($notes_eleve);
    
    echo "<p>Notes : " . implode(", ", $notes_eleve) . "</p>";
    echo "<p>Moyenne : " . number_format($moyenne, 2) . " / 20</p>";
    
    // Test avec un autre tableau
    $notes_eleve2 = [10, 10, 10];
    $moyenne2 = calculerMoyenne($notes_eleve2);
    echo "<p>Deuxième série (10, 10, 10) : Moyenne = " . number_format($moyenne2, 2) . "</p>";
    ?>
</body>
</html>