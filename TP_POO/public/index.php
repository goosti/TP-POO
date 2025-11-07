<?php

require_once __DIR__ . "/../vendor/autoload.php";

use App\Classes\Employe;
use App\Classes\Manager;
use App\Classes\Commercial;


$employe1 = new Manager("Alice Martin", 4000, 1000);

$employe2 = new Commercial("Bob Dupont", 2500, 10000, 3);

$employe3 = new Commercial("Clara Moreau", 2500, 15000, 3);

$tab = array(
    $employe1,
    $employe2,
    $employe3
);

foreach ($tab as $employeUnique) {
    echo $employeUnique . $employeUnique->getNom() . " |Identifiant : " . $employeUnique->getNumeroEmploye() . " |Salaire de base : " . $employeUnique->getSalaireBase() . " € |Salaire : " . $employeUnique->calculerSalaire() ." €<br>";
}

echo "<hr>";

$count = count($tab);

echo "Nombre totales d'employés : $count";

echo "<hr>";

echo $employe1->demanderConges(10) . "<br>";
echo $employe1->demanderConges(10+20);