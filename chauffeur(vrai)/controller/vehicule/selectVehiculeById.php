<?php

include("bdd/bdd.php");
include("model/vehicule/vehiculeModel.php");

$vehiculeModel = new Vehicule($bdd);
$vehiculeById = $vehiculeModel->selectbyid();


?>