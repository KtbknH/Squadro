<form method="post"> 
    <button type="submit" name="action" value="confirmer">confirm</button>
    <button type="submit" name="action" value="annuler">annuler</button>
</form>

<?php
    // Vérifie si une action a été soumise
    if (isset($_POST['action'])) {
        // Si l'action est "confirmer"
        if ($_POST['action'] === 'confirmer') {
            // Vérifie si les coordonnées de la pièce sont définies
            if (isset($_POST["piece"])) {
                $piece = $_POST["piece"];
                // Affiche les informations de déplacement
                echo "<p>Déplacement confirmé de la pièce de coordonnées : <strong>$piece</strong></p>";
                
            
            } else {
                // Affiche un message d'annulation si les coordonnées ne sont pas définies
                echo "<p>Déplacement annulé.</p>";
            }
        } else {
            // Affiche un message d'annulation si l'action est "annuler"
            echo "<p>Déplacement annulé.</p>";
        }
    }
?>