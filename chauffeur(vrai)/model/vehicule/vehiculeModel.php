<?php

class Vehicule{

    private $bdd;

    function __construct($bdd){
        $this->bdd = $bdd;
    }

    public function allVehicules(){
        $req = $this->bdd->prepare("SELECT * FROM vehicule");
        $req->execute();
        return $req->fetchall();
    }

    public function selectbyid(){
        $req = $this->bdd->prepare("SELECT * FROM vehicule WHERE ID = 1");
        $req->execute();
        return $req->fetchall();
    }

     public function ajouterVehicule($model, $immatriculation, $couleur, $nbplaces){

        /*var_dump($model);
        var_dump($immatriculation);
        var_dump($couleur);
        var_dump($nbplaces);
        die();*/

        $req = $this->bdd->prepare("INSERT INTO vehicule (model, immatriculation, couleur, nbplace) VALUES (:model, :immatriculation, :couleur, :nbplaces)");
        $req->bindParam(':model', $model);
        $req->bindParam(':immatriculation', $immatriculation);
        $req->bindParam(':couleur', $couleur);
        $req->bindParam(':nbplaces', $nbplaces);

        return $req->execute();
    }

    public function supprimerVehicule($idVehicule){
        
        $req = $this->bdd->prepare("DELETE FROM vehicule WHERE ID = :idVehicule");
        $req->bindParam(':idVehicule', $idVehicule);
        
        return $req->execute();
    }
}

?>