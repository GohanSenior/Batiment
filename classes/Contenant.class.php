<?php

abstract class Contenant
{

    // Attributs
    protected int $largeur;
    protected int $hauteur;
    protected int $profondeur;
    protected string $nom;

    /**
     * Constructeur
     * @param int $largeur
     * @param int $hauteur
     * @param int $profondeur
     * @param string $nom
     */
    public function __construct(int $largeur, int $hauteur, int $profondeur, string $nom)
    {
        $this->largeur = $largeur;
        $this->hauteur = $hauteur;
        $this->profondeur = $profondeur;
        $this->nom = $nom;
    }

    /**
     * Représentation textuelle
     * @return string
     */
    public function __tostring()
    {
        return static::class . ": " . $this->nom . " (L: " . $this->largeur . ", H: " . $this->hauteur . ", P: " . $this->profondeur . ")";
    }
}

