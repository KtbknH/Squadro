<?php
require_once "Squadro.php";
require_once "PieceSquadroUI.php";

class SquadroUIGenerator
{

    public const BOARD_SIZE = 9; // Taille du plateau (7x7)
    public const BORDER_VALUES_ALLER_BLANC = PlateauSquadro::BLANC_V_ALLER;
    public const BORDER_VALUES_RETOUR_BLANC = PlateauSquadro::BLANC_V_RETOUR;
    public const BORDER_VALUES_ALLER_NOIR = PlateauSquadro::NOIR_V_ALLER;
    public const BORDER_VALUES_RETOUR_NOIR = PlateauSquadro::NOIR_V_RETOUR;
    public const PIECE_WHITE = 'BE'; // Pièce blanche
    public const PIECE_BLACK = 'NN'; // Pièce noire
    public const PIECE_WR = 'BO'; // Pièce blanche retournée
    public const PIECE_BR = 'NS';
    public static function debutHtmlAvecStyle($titre)
    {
        return '<!DOCTYPE html>
    <html bgcolor="#ffffff">
    <head>
        <title>' . $titre . '</title>
        <style>
            .row { display: flex; }
            .cell { width: 50px; height: 50px; text-align: center; border: 1px solid black; }
            .active { background-color: lightgreen; }
            .disabled { background-color: lightgray; }
            html { background-color: #ffffff; }
        </style>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css">
    </head>
    <body>';
    }

    public static function debutHtml($titre)
    {
        return '<!DOCTYPE html>
    <html>
    <head>
        <title> ' . $titre . ' </title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.2/css/bulma.min.css">
    </head>
    <body class="position center">';
    }

    public static function finHtml()
    {
        return '</body>
    </html>';
    }
    /**
     * Génère la page affichant le plateau avec les pièces cliquables pour le joueur actif.
     * 
     * @param array $boardState L'état actuel du plateau de jeu (tableau 2D).
     * @param string $activePlayer Le joueur actif ("rouge" ou "jaune").
     * @return string Le HTML de la page.
     */
    public static function generateBoardPage(PlateauSquadro $plateauSquadro,$activePlayer)
    {
        $html = self::debutHtmlAvecStyle("Squadro - Joueur actif");
        $html .= "    <h1>Squadro - Joueur actif : " . htmlspecialchars($activePlayer) . "</h1>
            <form method='post' action='traiteAction.php'>
            <input type='hidden' name='action' value='ChoixPiece'>";         
        $html .= self::generateBoard($plateauSquadro, $activePlayer);
        $html .= "
            </form>" . self::finHtml();

        return $html;
    }

    /**
     * Génère une page demandant de confirmer un déplacement.
     * 
     * @param string $pieceX Les coordonnées de la pièce choisie.
     * @param string $pieceY Les coordonnées cibles.
     * @return string Le HTML de la page.
     */
    public static function generateConfirmationPage($pieceX, $pieceY)
    {
        return self::debutHtml("Squadro - Confirmation du déplacement") . "
            <div class='is-flex is-justify-content-center is-align-items-center'>
            <h1>Confirmation du déplacement</h1> 
            <p>Déplacer la pièce de [$pieceX , $pieceY] ?</p>
            <form method='post' action='traiteAction.php'>
                <input type='hidden' name='action' value='ConfirmationPiece'>
                <input type='hidden' name='x' value='$pieceX'>
                <input type='hidden' name='y' value='$pieceY'>
                <button name='actionBouton' value='confirmer'>Confirmer</button>
                <button name='actionBouton' value='annuler'>Annuler</button>
            </form> </div>" . self::finHtml();
    }

    /**
     * Génère une page affichant le plateau final et le message de victoire.
     * 
     * @param string $winner Le joueur gagnant.
     * @return string Le HTML de la page.
     */
    public static function generateEndGamePage(string $winner)
    {
        return self::debutHtml("Fin de la partie") .
            "<h1>Félicitations " . htmlspecialchars($winner) . " $winner ! Vous avez gagné !</h1>
            <form method='post' action='traiteAction.php'>
                <input type='hidden' name='action' value='rejouer'>
                <button name='restart' value='rejouer'>Rejouer</button>
            </form>" . self::finHtml();
    }

    /**
     * Génère le plateau de jeu.
     * @return string
     */
    public static function generateBoard(PlateauSquadro $board , $activePlayer)
    {
        $html = '<table class="table is-bordered" border="1" cellspacing="0" cellpadding="10" style="border-collapse: collapse; text-align: center;">';

        for ($row = 0; $row < self::BOARD_SIZE; $row++) {
            $html .= '<tr>';

            for ($col = 0; $col < self::BOARD_SIZE; $col++) {
                $html .= self::generateCell($board,$row, $col , $activePlayer);
            }

            $html .= '</tr>';
        }

        $html .= '</table>';
        return $html;
    }

    /**
     * Génération d'une cellule individuelle du plateau
     * @param int $row L'index de la ligne.
     * @param int $col L'index de la colonne.
     * @return string Le code HTML de la cellule.
     */
    private static function generateCell(PlateauSquadro $plateauSquadro,$row, $col , $activePlayer)
    {
        // Cas des coins vides
        if (self::isCorner($row, $col)) {
            return '<td class="has-background-grey">' . PieceSquadroUI::caseVide() . '</td>';
        }

        // Bordures extérieures
        if (self::isBorder($row, $col)) {
            $value = self::getBorderValue($row, $col);
            return '<td class="is-danger">' . PieceSquadroUI::caseRouge($value) . '</td>';
        }

        // Zone de jeu
        $content = self::getBoardContent($plateauSquadro,$row, $col);

        if ($content === self::PIECE_WHITE) {
            return '<td class="is-white">' . PieceSquadroUI::pieceBlanche(self::PIECE_WHITE, $row, $col, $activePlayer == PieceSquadro::BLANC) . '</td>';
        } elseif ($content === self::PIECE_BLACK) {
            return '<td class="is-dark">' . PieceSquadroUI::pieceNoire(self::PIECE_BLACK, $row, $col, $activePlayer == PieceSquadro::NOIR) . '</td>';
        } else {
            return '<td>' . PieceSquadroUI::caseVide() . '</td>';
        }
    }

    // Vérifie si une cellule est un coin
    private static function isCorner($row, $col)
    {
        return ($row == 1 && $col == 1) || ($row == 1 && $col == self::BOARD_SIZE - 2) ||
            ($row == self::BOARD_SIZE - 2 && $col == 1 || ($row == self::BOARD_SIZE - 2 && $col == self::BOARD_SIZE - 2));
    }

    // Vérifie si une cellule fait partie des bordures extérieures
    private static function isBorder($row, $col)
    {
        return $row == 0 || $row == self::BOARD_SIZE - 1 || $col == 0 || $col == self::BOARD_SIZE - 1;
    }

    // Récupère la valeur des bordures extérieures
    private static function getBorderValue($row, $col)
    {
        if ($row == 0 && ($col >=  2 && $col <= self::BOARD_SIZE - 3)) {
            return self::BORDER_VALUES_RETOUR_NOIR[$col - 2];
        } elseif ($col == 0 && ($row >=  2 && $row <= self::BOARD_SIZE - 3)) {
            return self::BORDER_VALUES_ALLER_BLANC[$row - 2];
        } elseif ($col == self::BOARD_SIZE - 1 && ($row >=  2 && $row <= self::BOARD_SIZE - 3)) {
            return self::BORDER_VALUES_RETOUR_BLANC[$row - 2];
        } elseif ($row == self::BOARD_SIZE - 1 && ($col >=  2 && $col <= self::BOARD_SIZE - 3)) {
            return self::BORDER_VALUES_ALLER_NOIR[$col - 2];
        }

        return '';
    }

    // Définit le contenu de la cellule en fonction des pièces
    private static function getBoardContent(PlateauSquadro $plateauSquadro ,$row, $col)
    {
        // Coordonnées des pièces initiales
        // $pieces = [
        //     [2, 1, self::PIECE_WHITE],
        //     [3, 1, self::PIECE_WHITE],
        //     [4, 1, self::PIECE_WHITE],
        //     [5, 1, self::PIECE_WHITE],
        //     [6, 1, self::PIECE_WHITE],
        //     [7, 2, self::PIECE_BLACK],
        //     [7, 4, self::PIECE_BLACK],
        //     [7, 6, self::PIECE_BLACK],
        //     [7, 3, self::PIECE_BLACK],
        //     [7, 5, self::PIECE_BLACK]
        // ];
        // foreach ($pieces as $piece) {
        //     if ($piece[0] == $row && $piece[1] == $col) {
        //         return $piece[2];
        //     }
        // }

        $piece = $plateauSquadro->getPiece($row - 1, $col - 1);
        $couleur = '';
        if($piece->getCouleur() == PieceSquadro::BLANC){
            $couleur = self::PIECE_WHITE;
        }elseif($piece->getCouleur() == PieceSquadro::NOIR){
            $couleur = self::PIECE_BLACK;
        }

        return $couleur; // Case vide
    }

    public static function choixCouleur(): string
    {
        return self::debutHtml("Choix de la couleur") . '
            <h1>Choisissez votre couleur</h1>
            <form method="post" action="traiteAction.php">
            <input type="hidden" name="action" value="choisir">
                <button type="Radio" name="couleur" value="Blanc">Blanc</button>
                <button type="Radio" name="couleur" value="Noir">Noir</button>
                
            </form>' . self::finHtml();
    }

    /**
     * Une page de detection d'erreur
     * @return string
     */
    public static function generateErrorPage()
    {
        return self::debutHtml("Erreur") . "<h1>Erreur</h1><p>Une erreur s'est produite.</p>" . self::finHtml();
    }

    /**
     * Une page de login
     * @return string
     */

    public static function generateLoginPage()
    {
        return '<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quantik</title>
    <link href="https://cdn.jsdelivr.net/npm/bulma@0.9.3/css/bulma.min.css" rel="stylesheet">
</head>
<body>
<section class="section">
    <div class="container has-text-centered">
        <h1 class="title">Quantik</h1>
        <div class="box">
            <h2 class="subtitle">Salon de jeux de </h2>
            <button class="button is-primary">Créer une nouvelle partie</button>
        </div>

        <div class="box">
            <h3 class="subtitle">Parties en cours</h3>
            <p class="has-text-grey">Aucune partie terminée</p>
        </div>

        <div class="box">
            <h3 class="subtitle">Parties en attente d\'adversaire</h3>
            <p class="has-text-grey">partie lancée par lakhdar</p>
            <p class="has-text-grey">partie lancée par tit</p>
            <p class="has-text-grey">partie lancée par lakhdar</p>
        </div>

        <div class="box">
            <h3 class="subtitle">Parties terminées</h3>
            <p class="has-text-grey">Aucune partie terminée</p>
        </div>

        <div class="box">
            <button class="button is-danger">Quitter session</button>
        </div>
    </div>
</section>
</body>
</html>';
    }
}
