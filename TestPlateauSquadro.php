<?php

require_once 'Squadro.php';
class TestPlateauSquadro{

  public function testConstructor(): void{
    $plateau = new PlateauSquadro();
    for($i = 0; $i < 7; $i++){
      for($j = 0; $j < 7; $j++){
        $piece = $plateau->getPiece( $i, $j );
        if(($i==0|| $i == 6) && ($j== 0 || $j == 6)){
          if($piece->getCouleur() != PieceSquadro::NEUTRE){
            echo "La pièce ($i, $j) est censée être neutre\n";
          } else if(($i == 1 || $i == 5) && $j== 0){
            echo "La pièce ($i, $j) est censée être blanche\n";
          } else if(($j == 1 || $j == 5) && $i == 0){
            echo "La pièce ($i, $j) est censée être blanche\n";
          }
        }
      }
    }
    echo "Test constructeur PlateauSquadro : OK\n";
  }

  public function testGetPlateau(): void{
    $plateau = new PlateauSquadro();
    $plateau2 = $plateau->getPlateau();
    $plateau3 = $plateau->getPlateau();
    if($plateau3 == $plateau2){
      echo "Test getPlateau : OK\n";
    }else{
      echo "Test getPlateau : KO\n";
    }
  }

  public function testGetPiece(): void{
    $piece = new PlateauSquadro();
    $piece = $piece->getPiece(0,0);
    if($piece->getCouleur() != PieceSquadro::NEUTRE){
      echo "Test getPiece : KO\n";
    }else{
      echo "Test getPiece : OK\n";
    }
  }

  public function testGetColonneJouable(): void{
      $colonne = new PlateauSquadro();
      $colonne = $colonne->getColonnesJouables();
      if($colonne == [1, 2, 3, 4, 5]){
        echo "Test getColonneJouable : OK\n";
      }else{
        echo "Test getColonneJouable : KO\n";
      }
  }

  public function testGetLigneJouable(): void{
    $Ligne = new PlateauSquadro();
    $Ligne = $Ligne->getLignesJouables();
    if($Ligne == [1,2, 3, 4, 5]){
      echo "Test getLigneJouable : OK\n";
    }else{
      echo "Test getLigneJouable : KO\n";
    }
  }

  public function testRetireLigneJouable(): void{
    $plateau = new PlateauSquadro();
    $ex = $plateau->getLignesJouables();
    $plateau->retireLigneJouable(2);
    $ligne = $plateau->getLignesJouables();
    if($ligne === $ex){
      echo "Test retireLigneJouable : KO\n";
    }else{
      echo "Test retireLigneJouable : OK\n";
    }
  }

  public function testRetireColonnes(): void{
    $plateau = new PlateauSquadro();
    $ex = $plateau->getColonnesJouables();
    $plateau->retireColonneJouable(2);
    $colonne = $plateau->getColonnesJouables();
    if($colonne === $ex){
      echo "Test retireLigneJouable : KO\n";
    }else{
      echo "Test retireLigneJouable : OK\n";
    }
  }

  public function testSetPiece() {
    $plateau = new PlateauSquadro();
    $piece = PieceSquadro::initBlancOuest();
    $plateau->setPiece($piece , 0 , 0);
    $piece2 = $plateau->getPiece(0, 0);
    if($piece == $piece2){
      echo "Test setPiece : OK\n";
    }else{
      echo "Test setPiece : KO\n";
    }
  }

  public function testGetCoorDestination(): void{
   $plateau = new PlateauSquadro(); 
   [$destX,$destY] = $plateau->getCoordDestination(4,6);
   if($destX === 4 && $destY === 6){
    echo"Test getCoorDestination : OK\n";
   } else {
    echo "Test getCoorDestination : KO\n";
   }
  }

  public function testGetDestination() : void{
     $plateau = new PlateauSquadro();
      $destination = $plateau->getDestination(4,6);
      assert($destination, $plateau->getDestination(4,6));
      $destination2 = $plateau->getDestination(4,6);
      assert($destination2, $plateau->getDestination(4,6));
      $destination3 = $plateau->getDestination(4,6);
      assert($destination3, $plateau->getDestination(4,6));
      echo "Test getDestination : OK\n";
  }
  public function testToString() : void{
    $plateau = new PlateauSquadro();
    assert($plateau instanceof PlateauSquadro);
    assert(is_string($plateau->__toString()));
    echo "Test toString : OK\n";
  }

  public function testJson() : void{
    $plateau = new PlateauSquadro();
    $json = json_encode($plateau);
    assert(is_string($json));
    echo "Test json : OK\n";
  }

  public function runTests(): void {
    echo "=== Début des tests ===\n";
    $this->testConstructor();
    $this->testGetPlateau();
    $this->testSetPiece();
    $this->testGetPiece();
    $this->testRetireColonnes();
    $this->testRetireLigneJouable();
    $this->testGetColonneJouable();
    $this->testGetCoorDestination();
    $this->testGetDestination();
    $this->testToString();
    $this->testJson() ;
    echo "=== Fin des tests ===\n";
  }


}

$testPlateauSquadro = new TestPlateauSquadro();
$testPlateauSquadro->runTests();
?>