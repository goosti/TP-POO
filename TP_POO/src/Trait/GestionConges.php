<?php

namespace App\Trait;

trait GestionConges
{
    public int $joursCongesRestants = 25;

    public function demanderConges($nombreJours)
    {
        if ($this->joursCongesRestants > $nombreJours) {
            $this->joursCongesRestants - $nombreJours;
            echo "Confirmation des jours de congés demandées";
        }else {
            echo "Vous n'avez plus assez de jours de congés disponible";
        }
    }
}