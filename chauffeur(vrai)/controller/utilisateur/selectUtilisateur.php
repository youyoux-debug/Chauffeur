<?php

INCLUDE('model/utilisateur/utilisateurModel.php');
INCLUDE('bdd/bdd.php');

$utilisateurController = new Utilisateur($bdd);
$utilisateurs = $utilisateurController->allUtilisateurs();


?>