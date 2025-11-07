<?php

namespace App\Classes;
use App\Interface\Payable;
use App\Trait\GestionConges;

abstract class Employe implements Payable
{
    use GestionConges;

    protected static int $identifiant = 0;
    protected string $nom;
    protected int $salaireBase;
    protected int $numeroEmploye = 0;

    public function __construct(
        $nom,
        $salaireBase
    )
    {
        $this->nom = $nom;
        Employe::$identifiant++;
        $this->numeroEmploye = Employe::$identifiant;
        $this->salaireBase = $salaireBase;
    }


    /**
     * Get the value of nom
     */ 
    public function getNom()
    {
        return $this->nom;
    }

    /**
     * Get the value of salaireBase
     */ 
    public function getSalaireBase()
    {
        return $this->salaireBase;
    }

    /**
     * Get the value of numeroEmploye
     */ 
    public function getNumeroEmploye()
    {
        return $this->numeroEmploye;
    }

    /**
     * Get the value of identifiant
     */ 
    public function getIdentifiant()
    {
        return self::$identifiant;
    }
}