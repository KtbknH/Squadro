<?php
require_once 'JoueurSquadro.php';
require_once 'PartieSquadro.php';
require_once 'connexion.php';

class PDOSquadro
{
    private static PDO $pdo;

    public static function initPDO(string $sgbd, string $host, string $db, string $user, string $password): void
    {
        switch ($sgbd) {
                /*            case 'mysql':
                TODO si nécessaire
                break;
                */
            case 'pgsql':
                self::$pdo = new PDO('pgsql:host=' . $host . ' dbname=' . $db . ' user=' . $user . ' password=' . $password);
                break;
            default:
                exit("Type de sgbd non correct : $sgbd fourni, 'pgsql' attendu");
        }

        // pour récupérer aussi les exceptions provenant de PDOStatement
        self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    /* requêtes Préparées pour l'entitePlayerSquadro */
    private static PDOStatement $createPlayerSquadro;
    private static PDOStatement $selectPlayerByName;

    /******** Gestion des requêtes relatives à JoueurSquadro *************/
    public static function createPlayer(string $name): JoueurSquadro
    {
        /** TODO **/
        $dsh = self::$pdo->prepare("INSERT INTO joueurSquadro (nom) VALUES (:name)");
        $dsh->execute([':name' => $name]);
        return new JoueurSquadro();
    }

    public static function selectPlayerByName(string $name): ?JoueurSquadro
    {
        /** TODO **/
        $dsh = self::$pdo->prepare("SELECT * FROM joueurSquadro WHERE joueurNom = :name");
        $dsh->execute([':name' => $name]);
        return new JoueurSquadro();
    }

    /* requêtes préparées pour l'entite PartieSquadro */
    private static PDOStatement $createPartieSquadro;
    private static PDOStatement $savePartieSquadro;
    private static PDOStatement $addPlayerToPartieSquadro;
    private static PDOStatement $selectPartieSquadroById;
    private static PDOStatement $selectAllPartieSquadro;
    private static PDOStatement $selectAllPartieSquadroByPlayerName;

    /******** Gestion des requêtes relatives à PartieSquadro *************/

    /**
     * initialisation et execution de $createPartieSquadro la requête préparée pour enregistrer une nouvelle partie
     */
    public static function createPartieSquadro(string $playerName, string $json): void
    {
        /** TODO **/
        $dsh = self::$pdo->prepare("INSERT INTO partieSquadro (joueur, json) VALUES (:playerName, :json)");
        $dsh->execute([':playerName' => $playerName, ':json' => $json]);
    }

    /**
     * initialisation et execution de $savePartieSquadro la requête préparée pour changer
     * l'état de la partie et sa représentation json
     */
    public static function savePartieSquadro(string $gameStatus, string $json, int $partieId): void
    {
        /** TODO **/
        $dsh = self::$pdo->prepare("UPDATE partieSquadro SET gameStatus = :gameStatus, json = :json WHERE partieId = :partieId");
        $dsh->execute([':gameStatus' => $gameStatus, ':json' => $json, ':partieId' => $partieId]);
    }

    /**
     * initialisation et execution de $addPlayerToPartieSquadro la requête préparée pour intégrer le second joueur
     */
    public static function addPlayerToPartieSquadro(string $playerName, string $json, int $gameId): void
    {
        /** TODO **/
        $dsh = self::$pdo->prepare("UPDATE partieSquadro SET joueur = :playerName, json = :json WHERE partieId = :gameId");
        $dsh->execute([':playerName' => $playerName, ':json' => $json, ':gameId' => $gameId]);
    }

    /**
     * initialisation et execution de $selectPartieSquadroById la requête préparée pour récupérer
     * une instance de PartieSquadro en fonction de son identifiant
     */
    public static function getPartieSquadroById(int $gameId): ?PartieSquadro
    {
        /** TODO **/
        $dsh = self::$pdo->prepare("SELECT * FROM partieSquadro WHERE partieId = :gameId");
        $dsh->execute([':gameId' => $gameId]);
        return new PartieSquadro($dsh->fetch());
    }
    /**
     * initialisation et execution de $selectAllPartieSquadro la requête préparée pour récupérer toutes
     * les instances de PartieSquadro
     */
    public static function getAllPartieSquadro(): array
    {
        /** TODO **/
        $dsh = self::$pdo->prepare("SELECT * FROM partieSquadro");
        $dsh->execute();
        return $dsh->fetchAll();
    }

    /**
     * initialisation et execution de $selectAllPartieSquadroByPlayerName la requête préparée pour récupérer les instances
     * de PartieSquadro accessibles au joueur $playerName
     * ne pas oublier les parties "à un seul joueur"
     */
    public static function getAllPartieSquadroByPlayerName(string $playerName): array
    {
        /** TODO **/
        $dsh = self::$pdo->prepare("SELECT * FROM partieSquadro WHERE joueur = :playerName");
        $dsh->execute([':playerName' => $playerName]);
        return $dsh->fetchAll();
    }
    /**
     * initialisation et execution de la requête préparée pour récupérer
     * l'identifiant de la dernière partie ouverte par $playername
     */
    public static function getLastGameIdForPlayer(string $playerName): int
    {
        /** TODO **/
        $dsh = self::$pdo->prepare("SELECT partieId FROM partieSquadro WHERE joueur = :playerName ORDER BY partieId DESC LIMIT 1");
        $dsh->execute([':playerName' => $playerName]);
        return $dsh->fetch();
    }
}
