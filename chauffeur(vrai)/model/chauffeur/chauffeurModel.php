<?php

class Chauffeur{

    private $bdd;

    function __construct($bdd){
        $this->bdd = $bdd;
    }

    //read
    public function allChauffeurs(){
        $req = $this->bdd->prepare("SELECT * FROM chauffeur");
        $req->execute();
        return $req->fetchall();
    }

    public function selectbyid(){
        $req = $this->bdd->prepare("SELECT * FROM chauffeur WHERE ID = 1");
        $req->execute();
        return $req->fetchall();
    }

    public function ajouterChauffeur($nom, $prenom, $age, $exp, $dispo){

        /*var_dump($nom);
        var_dump($prenom);
        var_dump($age);
        var_dump($exp);
        var_dump($dispo);
        die();*/

        $req = $this->bdd->prepare("INSERT INTO chauffeur (Nom, Prenom, Age, Experience, Disponibilite) VALUES (:nom, :prenom, :age, :exp, :dispo)");
        $req->bindParam(':nom', $nom);
        $req->bindParam(':prenom', $prenom);
        $req->bindParam(':age', $age);
        $req->bindParam(':exp', $exp);
        $req->bindParam(':dispo', $dispo);

        return $req->execute();
    }

    public function supprimerChauffeur($idChauffeur){
        
        $req = $this->bdd->prepare("DELETE FROM chauffeur WHERE ID = $idChauffeur");
        
        return $req->execute();
    }
}

?>