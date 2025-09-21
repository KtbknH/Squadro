<?php

declare(strict_types=1);

class PieceSquadroUI
{
    /**
     * Génère le code HTML pour une case vide.
     *
     * @return string Code HTML de la case vide.
     */
    public static function caseVide(): string
    {
        return '<button class="cell empty" type="button" disabled></button>';
    }
    

    /**
     * Génère le code HTML pour une case neutre.
     *
     * @return string Code HTML de la case neutre.
     */
   
    public static function caseNeutre(): string
{
    return '<button class="cell case-neutre has-background-grey" type="button" disabled></button>';
}

/**
 * Génère un bouton HTML désactivé avec la classe CSS "case-rouge".
 *
 * @return string Le code HTML du bouton.
 */
public static function caseRouge($c=' '): string
    {
        return '<button class="cell case-rouge" type="button" disabled>'.$c.'</button>';
    }

    /**
     * Génère le code HTML pour une pièce noire.
     *
     * @param int  $x         Coordonnée x de la pièce.
     * @param int  $y         Coordonnée y de la pièce.
     * @param bool $cliquable Indique si la pièce est cliquable.
     *
     * @return string Code HTML de la pièce noire.
     */
    public static function pieceNoire(string $n ,int $x, int $y, bool $cliquable): string
    {
        $disabled = $cliquable ? '' : 'disabled';
        return sprintf(
            '<button class="cell piece piece-black" name="piece" value="%d,%d" %s>'.$n.'</button>',
            $x,
            $y,
            $disabled
        );
    }

    /**
     * Génère le code HTML pour une pièce blanche.
     *
     * @param int  $x         Coordonnée x de la pièce.
     * @param int  $y         Coordonnée y de la pièce.
     * @param bool $cliquable Indique si la pièce est cliquable.
     *
     * @return string Code HTML de la pièce blanche.
     */
    public static function pieceBlanche(string $n ,int $x, int $y, bool $cliquable): string
    {
        $disabled = $cliquable ? '' : 'disabled';
        return sprintf(
            '<button class="cell piece piece-white" name="piece" value="%d,%d" %s>'.$n.'</button>',
            $x,
            $y,
            $disabled
        );
    }
    
}

