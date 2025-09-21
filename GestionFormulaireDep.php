<?php
        // Vérifie si une pièce noire a été cliquée
        if (isset($_POST['pieceNoire'])) {
            $pieceNoire = $_POST['pieceNoire'];
            // Affiche les coordonnées de la pièce noire cliquée
            echo "<p>Coordonnées de la pièce noire cliquée : <strong>$pieceNoire</strong></p>";
        }
        else if (isset($_POST['pieceBlanche'])) {
            $pieceBlanche = $_POST['pieceBlanche'];
            // Affiche les coordonnées de la pièce blanche cliquée
            echo "<p>Coordonnées de la pièce blanche cliquée : <strong>$pieceBlanche</strong></p>";
        }
        else {
            echo "<p>Aucune pièce n'a été cliquée.</p>";
        }
?>