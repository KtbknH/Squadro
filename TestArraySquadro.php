<?php
require_once 'Squadro.php'; 
class TestArraySquadro {
  public function testAddPiece() : void {
    echo 'Test addPiece : ';
    $piece = PieceSquadro::initBlancEst();
    $piece2 = PieceSquadro::initNoirNord();
    $piece3 = PieceSquadro::initNoirSud();
    $array = new ArrayPieceSquadro();
    $array->add($piece, $piece2, $piece3);
    assert($array->count() === 3);
    echo 'OK';
  }

  public function testRemove() : void {
    echo 'Test remove : ';
    $piece = PieceSquadro::initBlancEst();
    $piece2 = PieceSquadro::initNoirNord();
    $piece3 = PieceSquadro::initNoirSud();
    $array = new ArrayPieceSquadro();
    $array->add($piece, $piece2, $piece3);
    $array->remove(1);
    assert($array->count() === 2);
    echo 'OK';
  }

  public function testTostring() : void{
    echo 'Test __tostring : ';
    $piece = PieceSquadro::initBlancEst();
    $piece2 = PieceSquadro::initNoirNord();
    $piece3 = PieceSquadro::initNoirSud();
    $array = new ArrayPieceSquadro();
    $array->add($piece, $piece2, $piece3);
    $arrayString = $array->__tostring();
    assert($arrayString == 'BlancEst, NoirNord, NoirSud');
    echo 'OK';
  }

  public function testToJson() : void {
    echo 'Test toJson : ';
    $piece = PieceSquadro::initBlancEst();
    $piece2 = PieceSquadro::initNoirNord();
    $piece3 = PieceSquadro::initNoirSud();
    $array = new ArrayPieceSquadro();
    $array->add($piece, $piece2, $piece3);
    $arrayJson = $array->toJson();
    assert(json_encode($arrayJson) === json_encode([$piece->toJson(), $piece2->toJson(), $piece3->toJson()]));
    echo 'OK';
  }

  public function testOffsetExists() : void {
    echo 'Test offsetExists : ';
    $piece = PieceSquadro::initBlancEst();
    $piece2 = PieceSquadro::initNoirNord();
    $piece3 = PieceSquadro::initNoirSud();
    $array = new ArrayPieceSquadro();
    $array->add($piece, $piece2, $piece3);
    assert($array->offsetExists(1) === true);
    echo 'OK';
  }

  public function testOffsetGet() : void {
    echo 'Test offsetGet : ';
    $piece = PieceSquadro::initBlancEst();
    $piece2 = PieceSquadro::initNoirNord();
    $piece3 = PieceSquadro::initNoirSud();
    $array = new ArrayPieceSquadro();
    $array->add($piece, $piece2, $piece3);
    assert($array->offsetGet(1) === $piece2);
    echo 'OK';
  }

  public function testOffsetUnset() : void {
    echo 'Test offsetUnset : ';
    $piece = PieceSquadro::initBlancEst();
    $piece2 = PieceSquadro::initNoirNord();
    $piece3 = PieceSquadro::initNoirSud();
    $array = new ArrayPieceSquadro();
    $array->add($piece, $piece2, $piece3);
    $array->offsetUnset(1);
    assert($array->count() === 2);
    echo 'OK';
  }

  public function testCount() : void {
    echo 'Test count : ';
    $piece = PieceSquadro::initBlancEst();
    $piece2 = PieceSquadro::initNoirNord();
    $piece3 = PieceSquadro::initNoirSud();
    $array = new ArrayPieceSquadro();
    $array->add($piece, $piece2, $piece3);
    assert($array->count() === 3);
    echo 'OK';
  }


  
  public function runTests(): void {
    echo "=== Début des tests ===\n";
    $this->testAddPiece();
    $this->testRemove();
    $this->testTostring();
    $this->testToJson();
    $this->testOffsetExists();
    $this->testOffsetGet();
    $this->testOffsetUnset();
    $this->testCount();
    echo "=== Fin des tests ===\n";
  }
}

$test = new TestArraySquadro();
$test->runTests();
?>