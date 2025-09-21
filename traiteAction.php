<?php
require_once 'Squadro.php';
session_start();

// Vérifier si une action est envoyée
if (!isset($_POST['action']) OR !isset($_SESSION['plateau'])) {
    $_SESSION['etat'] = 'Erreur';
    header('Location: index.php');
    exit;
}


$action  = $_POST['action'];
$plateau = $_SESSION['plateau'];
$joueur  = $_SESSION['joueurActif'];
$actionSquadro = $_SESSION['actionSquadro'];

switch ($action) {
    case 'connecter':
        if (!isset($_POST['couleur'])) {
            $_SESSION['etat'] = 'Erreur';
            header('Location: index.php');
            break;
        }
        $_SESSION['etat'] = 'ChoixCouleur';
        break;
    case 'choisir':
        if (!isset($_POST['couleur'])) {
            $_SESSION['etat'] = 'Erreur';
            header('Location: index.php');
            break;
        }

        $couleur = $_POST['couleur'];
        $joueur = ($couleur == 'Blanc') ? PieceSquadro::BLANC : PieceSquadro::NOIR;
        $_SESSION['joueurActif'] = $joueur;
        $_SESSION['etat'] = 'ChoixPiece';
        break;
    
    case 'ChoixPiece':
        if (!isset($_POST['piece'])) {
            $_SESSION['etat'] = 'Erreur';
            break;
        }

        $_SESSION['piece'] = $_POST['piece'];
        //[$_SESSION['x'], $_SESSION['y']] = explode('-', $_SESSION['piece']);
        $_SESSION['x'] = $_SESSION['piece'][0];
        $_SESSION['y'] = $_SESSION['piece'][2];
        $_SESSION['etat'] = 'ConfirmationPiece';
        break;

    case 'ConfirmationPiece':
        // Vérification que la réponse est bien envoyée
        if (!isset($_POST['action'])) {
            $_SESSION['etat'] = 'Erreur';
            header('Location: index.php');
            exit;
        }
        $confirm = $_POST['actionBouton'];
        if ($confirm == 'confirmer') {
            $x = $_SESSION['x'];
            $y = $_SESSION['y'];

            // Déplacement de la pièce sur le plateau
            if ($actionSquadro->estJouablePiece($x - 1, $y - 1)) {
                $actionSquadro->jouePiece($x - 1, $y - 1);
                // Vérification de la victoire
                if ($actionSquadro->remporteVictoire($joueur)) {
                    $_SESSION['etat'] = 'Victoire';
                } else {
                    // Changer de joueur et retourner à l'état initial
                    $_SESSION['joueurActif'] = ($joueur == PieceSquadro::BLANC) ? PieceSquadro::NOIR : PieceSquadro::BLANC;
                    $_SESSION['etat'] = 'ChoixPiece';
                }
            } else {
                $_SESSION['etat'] = 'ChoixPiece';
            }
        } elseif ($confirm == 'annuler') {
            // Si l'utilisateur annule, on revient simplement au choix de pièce
            unset($_SESSION['x'], $_SESSION['y']);
            $_SESSION['etat'] = 'ChoixPiece';
        } else {
            $_SESSION['etat'] = 'Erreur';
        }
        break;
    case 'rejouer':
        session_destroy();
        header('Location: index.php');
        exit;

    default:
        echo $confirm;
        $_SESSION['etat'] = 'Erreur';
        header('Location: index.php');
}

// Redirection vers la page principale
header('Location: index.php');
exit;
?>
