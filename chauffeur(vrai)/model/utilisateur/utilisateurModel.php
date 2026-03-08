<?php


class Utilisateur{

    private $bdd;

    function __construct($bdd){
        $this->bdd = $bdd;
    }

    public function allUtilisateurs(){

        $req = $this->bdd->prepare("SELECT * FROM utilisateur");
        $req->execute();
        return $req->fetchAll();

    }

    public function ajouterUtilisateur($nom, $prenom, $email, $passw){

        $req = $this->bdd->prepare("INSERT INTO utilisateur(Nom, Prenom, Email, Passwrd) VALUES (:nom, :prenom, :email, :passw)");
        $req->bindParam(':nom', $nom);
        $req->bindParam(':prenom', $prenom);
        $req->bindParam(':email', $email);
        $req->bindParam(':passw', $passw);
        return $req->execute();
    }

    public function checkLogin($email, $mdp){

        $req = $this->bdd->prepare("SELECT * FROM utilisateur WHERE Email= :email AND Passwrd= :mdp");
        $req->bindParam(':email', $email);
        $req->bindParam(':mdp', $mdp);
        $req->execute();
        return $req->fetchAll();
    }

    public function supprimerUtilisateur($idUtilisateur){
        
        $req = $this->bdd->prepare("DELETE FROM utilisateur WHERE ID = $idUtilisateur");
        
        return $req->execute();
    }
}


?>