<?php
require_once('Squadro.php'); 
require_once('JoueurSquadro.php');
class PartieSquadro{

  const PLAYER_ONE = 0;
  const PLAYER_TWO = 1;
  private ?int $partieId = 0;
  private array $joueur = [];
  public int $joueurActif;
  public string $gameStatus = 'Initialized';
  public PlateauSquadro $plateau;

  public function __construct(JoueurSquadro $playeur){
    $this->joueur[self::PLAYER_ONE] = $playeur;
    $this->joueur[self::PLAYER_TWO] = $playeur;
    $this->joueurActif = self::PLAYER_ONE;
    $this->plateau = new PlateauSquadro();
  }

  public function addPlayer(JoueurSquadro $joueur){
    $this->joueur[] = $joueur->getIdJoueur();
  }

  public function getJoueurActif(): JoueurSquadro{
    return $this->joueur[$this->joueurActif];
  }

  public function getNomJoueurActif(): string{
    return $this->joueur[$this->joueurActif]->getNomJoueur();
  }

  public function __tostring(){
    return json_encode(['partieId' => $this->partieId, 'joueur' => $this->joueur, 
                              'joueurActif' => $this->joueurActif, 'gameStatus' => $this->gameStatus,
                               'plateau' => $this->plateau]);
  }

  public function getPartieId(): int{
    return $this->partieId;
  }

  public function setPartieId(int $partieId): void {
    $this->partieId = $partieId;
  }

  public function getJoueur(): array{
    return $this->joueur;
  }

  public function toJson(): string{
    return json_encode(['partieId' => $this->partieId, 'joueur' => $this->joueur, 
                              'joueurActif' => $this->joueurActif, 'gameStatus' => $this->gameStatus,
                               'plateau' => $this->plateau]);
  }

  public static function fromJson(string $json): PartieSquadro{
    $data = json_decode($json, true);
    $partie = new PartieSquadro(new JoueurSquadro());
    $partie->setPartieId($data['partieId']);
    $partie->joueur = $data['joueur'];
    $partie->joueurActif = $data['joueurActif'];
    $partie->gameStatus = $data['gameStatus'];
    $partie->plateau = $data['plateau'];
    $partie->partieId = $data['partieId'];
    return $partie;
  }
  

}