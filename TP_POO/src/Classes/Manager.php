<?php

namespace App\Classes;
use App\Classes\Employe;


class Manager extends Employe
{

    public function __construct(
        public string $nom,
        public int $salaireBase,
        public int $bonus,
    )
    {
        parent::__construct($nom, $salaireBase);
        $this->bonus = $bonus;
    }

    public function calculerSalaire()
    {
        return $this->salaireBase + $this->bonus;
    }

    public function __toString()
    {
        return "Manager : ";
    }
}