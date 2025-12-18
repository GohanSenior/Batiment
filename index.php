<?php

spl_autoload_register(function ($class_name) {
    require_once 'classes/' . $class_name . '.class.php';
});

try {

    $meuble1 = new Meuble(5, 3, 7);

    $meuble2 = new Meuble(2, 2, 4, "Table basse");

    $piece1 = new Piece(20, 10, 15, "Salon", 1);
    $piece1->ajouterMeuble($meuble1);
    // $piece1->ajouterMeuble($meuble2);

    $piece2 = new Piece(20, 10, 15, "Salle à manger", 5, 2);
    $piece2->ajouterMeuble($meuble1);
    $piece2->ajouterMeuble($meuble2);

    $batiment = new Batiment("123 Rue Principale", 4, 0);
    $batiment->ajouterPiece($piece1);
    $batiment->ajouterPiece($piece2);
    echo $batiment . "\n";

    // $batiment2 = new Batiment("456 Avenue Secondaire", 1, 0);
    // $batiment2->ajouterPiece($piece1);
    // $batiment2->ajouterPiece($piece2);
    // echo $batiment2 . "\n";

    echo "Nombre de pièces libres dans les bâtiments:" . "\n";
    echo "Batiment 1: " . $batiment->getNBPiecesLibre() . "\n";
    // echo "Batiment 2: " . $batiment2->getNBPiecesLibre() . "\n";

} catch (BatimentException $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
} catch (PieceException $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}