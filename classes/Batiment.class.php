<?php

spl_autoload_register(function ($classe) {
    include "classes/" . $classe . ".class.php";
});

class Batiment
{

    // Attributs
    private string $adresse;
    private int $nbPiecesMaxi;
    private int $nbPieces;
    private array $tabPieces = [];

    /**
     * Constructeur
     * @param string $adresse
     * @param int $nbPiecesMaxi
     * @param int $nbPieces
     */
    public function __construct(string $adresse, int $nbPiecesMaxi, int $nbPieces)
    {
        $this->adresse = $adresse;
        $this->nbPiecesMaxi = $nbPiecesMaxi;
        $this->nbPieces = $nbPieces;
    }

    /**
     * Recuperer le nombre de pieces
     * @return int
     */
    public function getnbPieces(): int
    {
        return $this->nbPieces;
    }

    /**
     * Recuperer le nombre de pieces max
     * @return int
     */
    public function getNbPiecesMaxi(): int
    {
        return $this->nbPiecesMaxi;
    }

    /**
     * Ajouter une piece au batiment
     * @param Piece $piece
     * @return void
     */
    public function ajouterPiece(Piece $piece): void
    {
        if ($this->nbPieces < $this->nbPiecesMaxi) {
            $this->tabPieces[] = $piece;
            $this->nbPieces++;
        } else {
            throw new BatimentException("Impossible d'ajouter la pièce " . $piece . ": nombre maximum de pièces atteint.");
        }
    }

    /**
     * Recuperer le nombre de pieces libres
     * @return int
     */
    public function getNBPiecesLibre(): int
    {
        return $this->nbPiecesMaxi - $this->nbPieces;
    }

    /**
     * Représentation textuelle
     * @return string
     */
    public function __tostring()
    {
        $description = "Batiment: " . $this->adresse . "\n";
        $description .= "Nombre de pièces: " . $this->nbPieces . " / " . $this->nbPiecesMaxi . "\n";
        $description .= "Pièces dans le bâtiment:\n";
        foreach ($this->tabPieces as $piece) {
            $description .= "- " . $piece . "\n";
        }
        return $description;
    }

}