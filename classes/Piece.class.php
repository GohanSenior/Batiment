<?php

spl_autoload_register(function ($classe) {
    include "classes/" . $classe . ".class.php";
});

class Piece extends Contenant
{

    // Attributs
    private int $nbMeublesMaxi;
    private int $nbMeubles;
    private array $tabMeubles = [];

    /**
     * Constructeur
     * @param int $largeur
     * @param int $hauteur
     * @param int $profondeur
     * @param string $nom
     * @param int $nbMeublesMaxi
     * @param int $nbMeubles
     */
    public function __construct(int $largeur, int $hauteur, int $profondeur, string $nom, int $nbMeublesMaxi, int $nbMeubles = 0)
    {
        parent::__construct($largeur, $hauteur, $profondeur, $nom);
        $this->nbMeublesMaxi = $nbMeublesMaxi;
        $this->nbMeubles = $nbMeubles;
    }

    /**
     * Recupere le nombre de meubles
     * @return int
     */
    public function getnbMeubles(): int
    {
        return $this->nbMeubles;
    }

    /**
     * Recupere le nombre de meubles max
     * @return int
     */
    public function getnbMeublesMaxi(): int
    {
        return $this->nbMeublesMaxi;
    }

    /**
     * Ajoute un meuble dans la pièce
     * @param Meuble $meuble
     * @return void
     */
    public function ajouterMeuble(Meuble $meuble): void
    {
        if ($this->nbMeubles < $this->nbMeublesMaxi && $this->getSurfaceLibre() >= $meuble->getSurface()) {
            $this->tabMeubles[] = $meuble;
            $this->nbMeubles++;
        } else {
            throw new PieceException("Impossible d'ajouter le meuble " . $meuble . " : capacité maximale atteinte.");
        }
    }

    /**
     * Calcul du volume
     * @return int
     */
    private function getVolume(): int
    {
        return $this->largeur * $this->hauteur * $this->profondeur;
    }

    /**
     * Calcul de la surface au sol
     * @return int
     */
    private function getSurface(): int
    {
        return $this->largeur * $this->profondeur;
    }

    /**
     * Calcul de la surface occupée par les meubles
     * @return int
     */
    public function getSurfaceMeubles(): int
    {
        $surfaceTotale = 0;
        foreach ($this->tabMeubles as $meuble) {
            $surfaceTotale += $meuble->getSurface();
        }
        return $surfaceTotale;
    }

    /**
     * Calcul de la surface libre
     * @return int
     */
    public function getSurfaceLibre(): int
    {
        return $this->getSurface() - $this->getSurfaceMeubles();
    }

    /**
     * Représentation textuelle
     * @return string
     */
    public function __tostring()
    {
        $description = parent::__tostring() . "\n";
        $description .= "Volume: " . $this->getVolume() . "\n";
        $description .= "Surface totale: " . $this->getSurface() . ", Surface libre: " . $this->getSurfaceLibre() . "\n";
        $description .= "Nombre de meubles: " . $this->nbMeubles . " / " . $this->nbMeublesMaxi . "\n";
        $description .= "Meubles dans la pièce:\n";
        foreach ($this->tabMeubles as $meuble) {
            $description .= "  - " . $meuble . "\n";
        }
        return $description;
    }
}