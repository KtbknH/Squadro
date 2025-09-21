<?php
require_once 'Squadro.php'; 
class TestPieceSquadro{

  //test de la fonction initVide
  public function testIniVide(){
    $piece = PieceSquadro::initVide();
    if($piece->getCouleur() == -1 && $piece->getDirection() == -2){
      echo "Test initVide : OK\n";
    }else{
      echo "Test initVide : KO\n";
    }
  }

  public function testIniNeutre(){
    $piece = PieceSquadro::initNeutre();
    if($piece->getCouleur() == -2 && $piece->getDirection() == -2){
      echo "Test initNeutre : OK\n";
    }else{
      echo "Test initNeutre : KO\n";
    }
  }

  public function testIniBlancOuest(){
    $piece = PieceSquadro::initBlancOuest();
    if($piece->getCouleur() == 0 && $piece->getDirection() == 3){
      echo "Test initBlancOuest : OK\n";
    }else{
      echo "Test initBlancOuest : KO\n";
    }
  }

  public function testIniBlancEst(){
    $piece = PieceSquadro::initBlancEst();
    if($piece->getCouleur() == 0 && $piece->getDirection() == 1){
      echo "Test initBlancEst : OK\n";
    }else{
      echo "Test initBlancEst : KO\n";
    }
  }

  public function testIniNoirSud(): void{
    $piece = PieceSquadro::initNoirSud();
    if($piece->getCouleur() == 1 && $piece->getDirection() == 2){
      echo "Test initNoirSud : OK\n";
    }else{
      echo "Test initNoirSud : KO\n";
    }
  }

  public function testIniNoirNord(): void{
    $piece = PieceSquadro::initNoirNord();
    if($piece->getCouleur() == 1 && $piece->getDirection() == 0){
      echo "Test initNoirNord : OK\n";
    }else{
      echo "Test initNoirNord : KO\n";
    }
  }

  public function testConstructor(): void{
    $piece = PieceSquadro::initNoirSud();
    if($piece->getCouleur() == 1 && $piece->getDirection() == 2){
      echo "Test Constructor : OK\n";
    }else{
      echo "Test Constructor : KO\n";
    }
  }

  public function testInvertionDirection(): void{
    $piece = PieceSquadro::initNoirNord();
    $piece->inverseDirection();
    if($piece->getCouleur() == 1 && $piece->getDirection() == 2){
      echo "Test InvertionDirection : OK\n";
    }else{
      echo "Test InvertionDirection : KO\n";
    }
  }

  public function testToJson(): void{
    $piece = PieceSquadro::initNoirSud();
    if($piece->toJson() == '{"couleur":1,"direction":2}'){
      echo "Test toJson : OK\n";
    }else{
      echo "Test toJson : KO\n";
    }
  }

  public function testToString(): void{
    $piece = PieceSquadro::initNoirNord();
    if($piece->__toString() == 'Couleur : 1 Direction : 0'){
      echo "Test toString : OK\n";
    }else{
      echo "Test toString : KO\n";
    }
  }
  
  public function runTests(): void {
    echo "=== Début des tests ===\n";
    $this->testIniVide();
    $this->testIniNeutre();
    $this->testIniBlancEst();
    $this->testIniBlancOuest();
    $this->testIniNoirNord();
    $this->testIniNoirSud();
    $this->testConstructor();
    $this->testInvertionDirection();
    $this->testToJson();
    $this->testToString();
    echo "=== Fin des tests ===\n";
  }
}

$test = new TestPieceSquadro();
$test->runTests();
?>