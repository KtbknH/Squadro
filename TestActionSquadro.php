<?php
 require_once 'Squadro.php';
class TestActionSquadro{
  public function testConstructeur():void{
    $plateau = new PlateauSquadro();
    $action = new ActionSquadro($plateau);
    echo "Test constructeur ActionSquadro : OK\n";
  }

  public function testEstJouablePiege():void{
    $plateau = new PlateauSquadro();
    $action = new ActionSquadro($plateau);echo $plateau->getPiece(2, 0)->getCouleur();
    echo "Test testJouablePiece : ";
    if($action->estJouablePiece(0,0) == true){
      echo "OK\n";
    }else{
      echo "KO\n";
    }
  }

  public function testJouePiece():void{
    $plateau = new PlateauSquadro();
    $action = new ActionSquadro($plateau);
    echo "Test jouePiece : ";
    echo $plateau->getPiece(1, 0)->getCouleur();
    echo $plateau->getPiece(1, 1)->getCouleur();
    $action->jouePiece(1,0);
    echo $plateau->getPiece(1, 0)->getCouleur();
    echo $plateau->getPiece(1, 1)->getCouleur();
    if($plateau->getPiece(1, 1)->getCouleur() != PieceSquadro::BLANC){
      echo "KO\n";
    }else{
      echo "OK\n";
    }
  }

  public function testReculePiece():void{
    $plateau = new PlateauSquadro();
    $action = new ActionSquadro($plateau);
    echo "Test reculePiece : ";
    $action->reculePiece(0,0);
    if($plateau->getPiece(0,0) == null){
      echo "KO\n";
    }else{
      echo "OK\n";
    }
  }

  public function testRemporteVictoire():void{
    $plateau = new PlateauSquadro();
    $action = new ActionSquadro($plateau);
    echo "Test remporteVictoire : ";
    if($action->remporteVictoire(PieceSquadro::NOIR) == true){
      echo "OK\n";
    }else{
      echo "KO\n";
    }
  } 


  public function runTest() : void{
    echo"=== Début des tests ===\n";
    $this->testConstructeur();
    $this->testJouePiece();
    $this->testRemporteVictoire(); 
    $this->testEstJouablePiege();
    $this->testReculePiece();
    echo"=== Fin des tests ===\n";
  }
}

$test = new TestActionSquadro();
$test->runTest();