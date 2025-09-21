<?php
/**
 * Représente une pièce de Squadro.
 */
class PieceSquadro
{
    /**
     * Constantes représentant les couleurs et directions.
     * - BLANC, NOIR : couleurs des pièces.
     * - VIDE, NEUTRE : types de cases non jouables.
     * - NORD, SUD, EST, OUEST : directions des déplacements.
     */
    public const BLANC = 0;
    public const NOIR = 1;
    public const VIDE = -1;
    public const NEUTRE = -2;

    public const NORD = 0;
    public const SUD = 2;
    public const EST = 1;
    public const OUEST = 3;

    private int $couleur;
    private int $direction;

    /**
     * Constructeur privé pour forcer l'utilisation des méthodes statiques.
     * 
     * @param int $couleur
     * @param int $direction
     */
    private function __construct(int $couleur, int $direction)
    {
        $this->couleur = $couleur;
        $this->direction = $direction;
    }

    /**
     * Retourne la couleur de la pièce.
     * 
     * @return int
     */
    public function getCouleur(): int
    {
        return $this->couleur;
    }

    /**
     * Retourne la direction de la pièce.
     * 
     * @return int
     */
    public function getDirection(): int
    {
        return $this->direction;
    }

    /**
     * Inverse la direction d'une pièce lorsqu'elle atteint sa case de retournement.
     */
    public function inverseDirection(): void
    {
        if ($this->direction === self::NORD) {
            $this->direction = self::SUD;
        } elseif ($this->direction === self::SUD) {
            $this->direction = self::NORD;
        } elseif ($this->direction === self::EST) {
            $this->direction = self::OUEST;
        } elseif ($this->direction === self::OUEST) {
            $this->direction = self::EST;
        }
    }

    /**
     * Retourne une représentation en chaîne de caractères de la pièce.
     * 
     * @return string
     */
    public function __toString(): string
    {
        return "PieceSquadro [Couleur: {$this->couleur}, Direction: {$this->direction}]";
    }

    /**
     * Initialise une pièce vide.
     * 
     * @return self
     */
    public static function initVide(): self
    {
        return new self(self::VIDE, self::NEUTRE);
    }

    /**
     * Initialise une pièce neutre.
     * 
     * @return self
     */
    public static function initNeutre(): self
    {
        return new self(self::NEUTRE, self::NEUTRE);
    }

    /**
     * Initialise une pièce noire orientée vers le nord.
     * 
     * @return self
     */
    public static function initNoirNord(): self
    {
        return new self(self::NOIR, self::NORD);
    }

    /**
     * Initialise une pièce noire orientée vers le sud.
     * 
     * @return self
     */
    public static function initNoirSud(): self
    {
        return new self(self::NOIR, self::SUD);
    }

    /**
     * Initialise une pièce blanche orientée vers l'est.
     * 
     * @return self
     */
    public static function initBlancEst(): self
    {
        return new self(self::BLANC, self::EST);
    }

    /**
     * Initialise une pièce blanche orientée vers l'ouest.
     * 
     * @return self
     */
    public static function initBlancOuest(): self
    {
        return new self(self::BLANC, self::OUEST);
    }

    /**
     * Convertit la pièce en format JSON.
     * 
     * @return string
     */
    public function toJson(): string
    {
        return json_encode([
            'couleur' => $this->couleur,
            'direction' => $this->direction,
        ]);
    }

    /**
     * Crée une pièce à partir d'une chaîne JSON.
     * 
     * @param string $json
     * @return self
     */
    public static function fromJson(string $json): self
    {
        $data = json_decode($json, true);
        return new self($data['couleur'], $data['direction']);
    }
}

/**
 * Représente un tableau de pièces de Squadro.
 */
class ArrayPieceSquadro implements \ArrayAccess, \Countable
{
    private array $pieces = [];

    /**
     * Ajoute une pièce au tableau.
     * 
     * @param PieceSquadro $piece
     */
    public function add(PieceSquadro $piece): void
    {
        $this->pieces[] = $piece;
    }

    /**
     * Supprime une pièce du tableau à l'index spécifié.
     * 
     * @param int $index
     */
    public function remove(int $index): void
    {
        if (isset($this->pieces[$index])) {
            unset($this->pieces[$index]);
            $this->pieces = array_values($this->pieces); // Réindexation
        }
    }

    /**
     * Retourne une représentation en chaîne de caractères du tableau de pièces.
     * 
     * @return string
     */
    public function __toString(): string
    {
        return implode(", ", array_map(fn($piece) => (string)$piece, $this->pieces));
    }

    /**
     * Convertit le tableau de pièces en format JSON.
     * 
     * @return string
     */
    public function toJson(): string
    {
        return json_encode(array_map(fn($piece) => $piece->toJson(), $this->pieces));
    }

    /**
     * Crée un tableau de pièces à partir d'une chaîne JSON.
     * 
     * @param string $json
     * @return self
     */
    public static function fromJson(string $json): self
    {
        $data = json_decode($json, true);
        $array = new self();
        foreach ($data as $pieceJson) {
            $array->add(PieceSquadro::fromJson($pieceJson));
        }
        return $array;
    }

    /**
     * Vérifie si une pièce existe à l'index spécifié.
     * 
     * @param mixed $offset
     * @return bool
     */
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->pieces[$offset]);
    }

    /**
     * Retourne la pièce à l'index spécifié.
     * 
     * @param mixed $offset
     * @return mixed
     */
    public function offsetGet(mixed $offset): mixed
    {
        return $this->pieces[$offset];
    }

    /**
     * Définit une pièce à l'index spécifié.
     * 
     * @param mixed $offset
     * @param mixed $value
     */
    public function offsetSet(mixed $offset, mixed $value): void
    {
        if (!$value instanceof PieceSquadro) {
            throw new \InvalidArgumentException("Value must be of type PieceSquadro.");
        }
        if ($offset === null) {
            $this->pieces[] = $value;
        } else {
            $this->pieces[$offset] = $value;
        }
    }

    /**
     * Supprime la pièce à l'index spécifié.
     * 
     * @param mixed $offset
     */
    public function offsetUnset(mixed $offset): void
    {
        unset($this->pieces[$offset]);
    }

    /**
     * Retourne le nombre de pièces dans le tableau.
     * 
     * @return int
     */
    public function count(): int
    {
        return count($this->pieces);
    }
}

/**
 * Représente le plateau du jeu Squadro.
 */
class PlateauSquadro
{
    /**
     * Constantes de vitesse des pièces (cases par coup).
     * - BLANC_V_ALLER, BLANC_V_RETOUR : Vitesse des pièces blanches.
     * - NOIR_V_ALLER, NOIR_V_RETOUR : Vitesse des pièces noires.
     */
    public const BLANC_V_ALLER = [1, 3, 2, 3, 1];
    public const BLANC_V_RETOUR = [3, 1, 2, 1, 3];
    public const NOIR_V_ALLER = [3, 1, 2, 1, 3];
    public const NOIR_V_RETOUR = [1, 3, 2, 3, 1];

    private array $plateau;
    private array $lignesJouables = [1, 2, 3, 4, 5];
    private array $colonnesJouables = [1, 2, 3, 4, 5];

    /**
     * Constructeur de la classe PlateauSquadro.
     */
    public function __construct()
    {
        $this->initCasesVides();
        $this->initCasesNeutres();
        $this->initCasesBlanches();
        $this->initCasesNoires();
    }

    /**
     * Initialise le plateau avec des cases vides.
     */
    private function initCasesVides(): void
    {
        $this->plateau = array_fill(0, 7, new ArrayPieceSquadro());
        for ($i = 0; $i < 7; $i++) {
            $this->plateau[$i] = new ArrayPieceSquadro();
            for ($j = 0; $j < 7; $j++) {
                $this->plateau[$i]->add(PieceSquadro::initVide());
            }
        }
    }

    /**
     * Initialise les cases neutres (coins du plateau).
     */
    private function initCasesNeutres(): void
    {
        $this->plateau[0][0] = PieceSquadro::initNeutre();
        $this->plateau[0][6] = PieceSquadro::initNeutre();
        $this->plateau[6][0] = PieceSquadro::initNeutre();
        $this->plateau[6][6] = PieceSquadro::initNeutre();
    }

    /**
     * Initialise les pièces blanches sur les lignes jouables.
     */
    private function initCasesBlanches(): void
    {
        foreach ($this->lignesJouables as $ligne) {
            $this->plateau[$ligne][0] = PieceSquadro::initBlancEst();
        }
    }

    /**
     * Initialise les pièces noires sur les colonnes jouables.
     */
    private function initCasesNoires(): void
    {
        foreach ($this->colonnesJouables as $colonne) {
            $this->plateau[6][$colonne] = PieceSquadro::initNoirNord();
        }
    }

    /**
     * Retourne le plateau de jeu.
     * 
     * @return array
     */
    public function getPlateau(): array
    {
        return $this->plateau;
    }

    /**
     * Définit une pièce à une position spécifique sur le plateau.
     * 
     * @param PieceSquadro $piece
     * @param int $x
     * @param int $y
     */
    public function setPiece(PieceSquadro $piece, int $x, int $y): void
    {
        $this->plateau[$x][$y] = $piece;
    }

    /**
     * Retourne la pièce à une position spécifique sur le plateau.
     * 
     * @param int $x
     * @param int $y
     * @return PieceSquadro
     */
    public function getPiece(int $x, int $y): PieceSquadro
    {
        return $this->plateau[$x]->offsetGet($y);
    }

    /**
     * Supprime une ligne jouable.
     * 
     * @param int $index
     */
    public function retireLigneJouable(int $index): void
    {
        $this->lignesJouables = array_diff($this->lignesJouables, [$index]);
    }

    /**
     * Supprime une colonne jouable.
     * 
     * @param int $index
     */
    public function retireColonneJouable(int $index): void
    {
        $this->colonnesJouables = array_diff($this->colonnesJouables, [$index]);
    }

    /**
     * Calcule les coordonnées de destination d'une pièce.
     * 
     * @param int $x
     * @param int $y
     * @return array
     */
    public function getCoordDestination(int $x, int $y): array
    {   
        if($this->getPiece($x, $y)->getCouleur() === PieceSquadro::BLANC) {
            $vitesse = $this->getPiece($x, $y)->getDirection() === PieceSquadro::EST ? self::BLANC_V_ALLER[$x - 1] : self::BLANC_V_RETOUR[$x - 1] * -1;
            $y = max(min($y + $vitesse, 6), 0);
        } else {
            $vitesse = $this->getPiece($x, $y)->getDirection() === PieceSquadro::NORD ? self::NOIR_V_ALLER[$y - 1] * -1 : self::NOIR_V_RETOUR[$y - 1];
           $x = max(min($x + $vitesse, 6), 0);
        }
        return [$x, $y];
    }

    /**
     * Retourne la pièce à la destination calculée.
     * 
     * @param int $x
     * @param int $y
     * @return PieceSquadro
     */
    public function getDestination(int $x, int $y): PieceSquadro
    {
        [$destX, $destY] = $this->getCoordDestination($x, $y);
        return $this->getPiece($destX, $destY);
    }

    /**
     * Retourne les lignes jouables.
     * 
     * @return array
     */
    public function getLignesJouables(): array
    {
        return $this->lignesJouables;
    }

    /**
     * Retourne les colonnes jouables.
     * 
     * @return array
     */
    public function getColonnesJouables(): array
    {
        return $this->colonnesJouables;
    }

    /**
     * Convertit le plateau en format JSON.
     * 
     * @return string
     */
    public function toJson(): string
    {
        return json_encode($this->plateau);
    }

    /**
     * Crée un plateau à partir d'une chaîne JSON.
     * 
     * @param string $json
     * @return self
     */
    public static function fromJson(string $json): self
    {
        $data = json_decode($json, true);
        $plateau = new self();
        foreach ($data as $x => $row) {
            foreach ($row as $y => $pieceJson) {
                $plateau->setPiece(PieceSquadro::fromJson($pieceJson), $x, $y);
            }
        }
        return $plateau;
    }

    /**
     * Retourne une représentation en chaîne de caractères du plateau.
     * 
     * @return string
     */
    public function __toString(): string
    {
        return implode("\n", array_map(fn($row) => (string)$row, $this->plateau));
    }
}

/**
 * Gère les actions et les règles du jeu Squadro.
 */
class ActionSquadro
{
    private PlateauSquadro $plateau;

    /**
     * Constructeur de la classe ActionSquadro.
     * 
     * @param PlateauSquadro $p
     */
    public function __construct(PlateauSquadro $p)
    {
        $this->plateau = $p;
    }

    /**
     * Vérifie si une pièce peut être jouée.
     * 
     * @param int $x
     * @param int $y
     * @return bool
     */
    public function estJouablePiece(int $x, int $y): bool
    {
        $piece = $this->plateau->getPiece($x, $y);
        $pieceDest = $this->plateau->getDestination($x, $y);
        return ($piece->getCouleur() === PieceSquadro::BLANC || $piece->getCouleur() === PieceSquadro::NOIR) && ($pieceDest->getCouleur() === PieceSquadro::VIDE);
    }

    /**
     * Joue une pièce, applique les règles de retournement et les reculs des adversaires.
     * 
     * @param int $x
     * @param int $y
     * @throws \Exception
     */
    public function jouePiece(int $x, int $y): bool
    {
        $piece = $this->plateau->getPiece($x, $y);

        if (!$this->estJouablePiece($x, $y)) {
            return false;
        }
        [$destX, $destY] = $this->plateau->getCoordDestination($x, $y);
        $this->plateau->setPiece(PieceSquadro::initVide(), $x, $y);
        

        // Règles de retournement
        if (($piece->getCouleur() === PieceSquadro::BLANC && $destY === 6) ||($piece->getCouleur() === PieceSquadro::NOIR && $destX === 0)) {
            $piece->inverseDirection();
        }

        // Recule
        if ($piece->getCouleur() === PieceSquadro::BLANC) {
            for ($j = $y ; $j < $destY; $j++) {
                if ($this->plateau->getPiece($x, $j)->getCouleur() != PieceSquadro::VIDE) {
                    $this->reculePiece($x, $j);
                    $destY = $j + 1;   
                }
            }
            
        } else  if($piece->getCouleur() === PieceSquadro::NOIR){
            for ($i = $destX ; $i < $x; $i++) {
                if ($this->plateau->getPiece($i, $y)->getCouleur() != PieceSquadro::VIDE) {
                    $this->reculePiece($i, $y);
                    $destX = $i - 1;
                }
            }
        }
        $this->plateau->setPiece($piece, $destX, $destY);
        // sortir les pièces apres le retour a l'etat initial
        if ($piece->getCouleur() === PieceSquadro::BLANC && $piece->getDirection() === PieceSquadro::OUEST && $destY === 0) {
            $this->sortPiece($piece->getCouleur(), $destX);         
        } else if ($piece->getCouleur() === PieceSquadro::NOIR && $piece->getDirection() === PieceSquadro::SUD && $destX === 6) {
            $this->sortPiece($piece->getCouleur(), $destY);
        } 

        return true;
    }

    /**
     * Recule une pièce à son point de départ.
     * 
     * @param int $x
     * @param int $y
     */
    public function reculePiece(int $x, int $y): void
    {
        $piece = $this->plateau->getPiece($x, $y);
        if ($piece->getCouleur() === PieceSquadro::BLANC) {
            if ($piece->getDirection() === PieceSquadro::EST)
                $this->plateau->setPiece($piece, $x, 0);
            else
                $this->plateau->setPiece($piece, $x, 6);
        } elseif ($piece->getCouleur() === PieceSquadro::NOIR) {
            if ($piece->getDirection() === PieceSquadro::NORD)
                $this->plateau->setPiece($piece, 6, $y);
            else
                $this->plateau->setPiece($piece, 0, $y);
        }
        $this->plateau->setPiece(PieceSquadro::initVide(), $x, $y);

    }

    public function sortPiece(int $couleur , int $rang): void
    {
        if ($couleur == PieceSquadro::BLANC) {
            $this->plateau->setPiece(PieceSquadro::initVide(), $rang, 0);
            $this->plateau->retireLigneJouable($rang);
        } else if ($couleur == PieceSquadro::NOIR) {
            $this->plateau->setPiece(PieceSquadro::initVide(), 6, $rang);
            $this->plateau->retireColonneJouable($rang);
        }
    }

    /**
     * Teste si une couleur a remporté la partie.
     * 
     * @param int $couleur
     * @return bool
     */
    public function remporteVictoire(int $couleur): bool
    {
        if ($couleur == PieceSquadro::BLANC) 
            return count($this->plateau->getLignesJouables()) <= 1; 
        if ($couleur == PieceSquadro::NOIR) 
            return count($this->plateau->getColonnesJouables()) <= 1;
        return false;
    }
}
?>