<?php
session_start();

INCLUDE('../../model/utilisateur/utilisateurModel.php');
INCLUDE('../../bdd/bdd.php');


if(isset($_POST['action'])){
    //var_dump($_POST);
    //die();

    $utilisateurController = new utilisateurController($bdd);
    switch($_POST['action']){

        case 'ajouter' :
            //var_dump($_POST);
            //die();
            $utilisateurController->create();
            break;
        case 'connexion' :
            //var_dump($_POST);
            //die();
            $utilisateurController->checkLogin();
            break;
        case 'supprimer' :

            $utilisateurController->delete();
            break;
        default:
            header('Location:http://127.0.0.1/chauffeur/index.php?page=accueil');
            break;
    }
}

class utilisateurController{

    private $bdd, $utilisateur;

    function __construct($bdd){

        $this->bdd = $bdd;
        $this->utilisateur = new Utilisateur($bdd);
    }

    public function create(){

        $this->utilisateur->ajouterUtilisateur($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['passw']);

        header('Location:http://127.0.0.1/chauffeur/index.php?page=listeUtilisateur');
    }

    public function checkLogin(){

        $login = $this->utilisateur->checkLogin($_POST['email'], $_POST['mdp']);

        if(!$login){
            header('Location:http://127.0.0.1/chauffeur/index.php?page=accueil');
        }

        $_SESSION['user'] = $login[0];
        header('Location:http://127.0.0.1/chauffeur/index.php?page=accueil');
        
    }

    public function delete(){
    
        $this->utilisateur->supprimerUtilisateur($_POST['idUtilisateur']);

        header('Location:http://127.0.0.1/chauffeur/index.php?page=listeUtilisateur');
    }
}


?>