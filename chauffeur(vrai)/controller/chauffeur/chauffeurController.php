<?php
//var_dump($_POST);

include('../../model/chauffeur/chauffeurModel.php');
include('../../bdd/bdd.php');

if(isset($_POST['action'])){
    //var_dump($_POST['action']);
    //die();

    $chauffeurController = new chauffeurController($bdd);
    switch($_POST['action']){

        case 'ajouter':
            //var_dump($_POST);
            //die();
            $chauffeurController->create();    
            break;
        case 'update':
            break;
        case 'supprimer':

            $chauffeurController->delete();
            break;

        default:
            header('Location:http://127.0.0.1/chauffeur/index.php?page=accueil');
            break;
    }

}

class chauffeurController{

    private $chauffeur, $bdd;

    function __construct($bdd)
    {
        $this->chauffeur = new Chauffeur($bdd);
        $this->bdd = $bdd;
    }

    public function create(){
        //var_dump($_POST);
        //die();
        $this->chauffeur->ajouterChauffeur($_POST['nom'], $_POST['prenom'], $_POST['age'], $_POST['exp'], $_POST['dispo']);

        header('Location:http://127.0.0.1/chauffeur/index.php?page=chauffeur');            
    }

    public function delete(){
    
        $this->chauffeur->supprimerChauffeur($_POST['idChauffeur']);

        header('Location:http://127.0.0.1/chauffeur/index.php?page=chauffeur');
    }
}

?>