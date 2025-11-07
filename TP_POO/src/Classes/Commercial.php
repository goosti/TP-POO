<?php

namespace App\Classes;
use App\Classes\Employe;

class Commercial extends Employe
{
    public function __construct(
        public string $nom,
        public int $salaireBase,
        public int $ventesRealisees,
        public int $tauxCommission
    )
    {
        parent::__construct($nom, $salaireBase);
        $this->ventesRealisees = $ventesRealisees;
        $this->tauxCommission = $tauxCommission;
    }

    public function calculerSalaire()
    {
        return $this->salaireBase + ($this->ventesRealisees * $this->tauxCommission / 100);
    }

    public function __toString()
    {
        return "Commercial : ";
    }
}