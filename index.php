<?php
// Inclure les fichiers nécessaires
require_once 'SquadroUIGeretor.php';
require_once 'Squadro.php';
session_start();

// Initialisation des variables de session si nécessaire
if (!isset($_SESSION['etat'])) {
    $_SESSION['etat'] = 'ChoixCouleur'; // État initial
    $_SESSION['plateau'] = new PlateauSquadro();
    $_SESSION['actionSquadro'] = new ActionSquadro($_SESSION['plateau']);
    $_SESSION['joueurActif'] = 0; // Joueur actif par défaut
}

// Détermine l'état actuel de l'application
$etat = $_SESSION['etat'];

// Gestion des états
switch ($etat) {
    case 'ChoixCouleur':
        // Afficher le plateau avec les pièces cliquables
         echo SquadroUIGenerator::choixCouleur();
        break;
    case 'ChoixPiece':
        // Afficher le plateau avec les pièces cliquables
       echo SquadroUIGenerator::generateBoardPage($_SESSION['plateau'],$_SESSION['joueurActif']);
        break;

    case 'ConfirmationPiece':
        // Afficher la page de confirmation pour la pièce sélectionnée
        echo SquadroUIGenerator::generateConfirmationPage($_SESSION['x'], $_SESSION['y']);
        break;

    case 'Victoire':
        // Afficher la page de victoire
        echo SquadroUIGenerator::generateBoardPage($_SESSION['plateau'],$_SESSION['joueurActif']);
        echo SquadroUIGenerator::generateEndGamePage($_SESSION['joueurActif']);
        break;

    case 'Erreur':
        // Afficher une page d'erreur générique
        echo "<p>Une erreur s'est produite. Veuillez réessayer.</p>";
        break;
    default:
        echo "<p>État inconnu.</p>";
        break;
    
}

?>