<?php

include('bdd/bdd.php');
include('model/chauffeur/chauffeurModel.php');

$chauffeur = new Chauffeur($bdd);
$allChauffeurs = $chauffeur->allChauffeurs();

?>