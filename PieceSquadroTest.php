<?php

declare(strict_types=1);

require_once 'PieceSquadroUI.php';

function testCaseVide(): void
{
    $result = PieceSquadroUI::caseVide();
    $expected = '<button class="cell empty" type="button" disabled></button>';
    assert($result === $expected, 'Échec du test pour caseVide');
}

function testCaseNeutre(): void
{
    $result = PieceSquadroUI::caseNeutre();
    $expected = '<button class="cell case-neutre" type="button" disabled></button>';
    assert($result === $expected, 'Échec du test pour caseNeutre');
}

function testPieceNoire(): void
{
    $resultCliquable = PieceSquadroUI::pieceNoire(1, 2, true);
    $expectedCliquable = '<button class="cell piece piece-black" name="piece" value="1,2" ></button>';
    assert($resultCliquable === $expectedCliquable, 'Échec du test pour pieceNoire (cliquable)');

    $resultNonCliquable = PieceSquadroUI::pieceNoire(3, 4, false);
    $expectedNonCliquable = '<button class="cell piece piece-black" name="piece" value="3,4" disabled></button>';
    assert($resultNonCliquable === $expectedNonCliquable, 'Échec du test pour pieceNoire (non cliquable)');
}

function testPieceBlanche(): void
{
    $resultCliquable = PieceSquadroUI::pieceBlanche(5, 6, true);
    $expectedCliquable = '<button class="cell piece piece-white" name="piece" value="5,6" ></button>';
    assert($resultCliquable === $expectedCliquable, 'Échec du test pour pieceBlanche (cliquable)');

    $resultNonCliquable = PieceSquadroUI::pieceBlanche(7, 8, false);
    $expectedNonCliquable = '<button class="cell piece piece-white" name="piece" value="7,8" disabled></button>';
    assert($resultNonCliquable === $expectedNonCliquable, 'Échec du test pour pieceBlanche (non cliquable)');
}

// Exécution des tests
function runTests(): void
{
    testCaseVide();
    testCaseNeutre();
    testPieceNoire();
    testPieceBlanche();
    echo "Tous les tests sont passés avec succès !\n";
}

runTests();
