<?php

class Meuble extends Contenant
{

    /**
     * Constructeur
     * @param int $largeur
     * @param int $hauteur
     * @param int $profondeur
     * @param string $nom
     */
    public function __construct(int $largeur, int $hauteur, int $profondeur, string $nom = "generique")
    {
        parent::__construct($largeur, $hauteur, $profondeur, $nom);
    }

    /**
     * Calcul du volume
     * @return int
     */
    public function getVolume(): int
    {
        return $this->largeur * $this->hauteur * $this->profondeur;
    }

    /**
     * Calcul de la surface au sol
     * @return int
     */
    public function getSurface(): int
    {
        return $this->largeur * $this->profondeur;
    }

    /**
     * Représentation textuelle
     * @return string
     */
    public function __tostring()
    {
        return parent::__tostring();
    }
}