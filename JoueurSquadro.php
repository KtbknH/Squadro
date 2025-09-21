<?php

class JoueurSquadro{

  private string $nom;
  private int $id;

  public function getNomJoueur(): string {
    return $this->nom;
  }

  public function getIdJoueur(): int {
    return $this->id;
  }

  public function setNomJoueur(string $nom): void {
    $this->nom = $nom;
  }

  public function setId(int $id): void {
    $this->id = $id;
  }

  public function toJson(): string {
    return json_encode(['id' => $this->id, 'nom' => $this->nom]);
  }

  public static function fromJson(string $json): JoueurSquadro{
    $data = json_decode($json, true);
    $joueur = new JoueurSquadro();
    $joueur->setId($data['id']);
    $joueur->setNomJoueur($data['nom']);
    return $joueur;
  }
  
}


