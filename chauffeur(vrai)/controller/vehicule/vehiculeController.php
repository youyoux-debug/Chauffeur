<?php
//var_dump($_POST);

include('../../model/vehicule/vehiculeModel.php');
include('../../bdd/bdd.php');

if(isset($_POST['action'])){
    //var_dump($_POST['action']);
    //die();

    $vehiculeController = new vehiculeController($bdd);
    switch($_POST['action']){

        case 'ajouter':
            //var_dump($_POST);
            //die();
            $vehiculeController->create();    
            break;
        case 'update':
            break;
        case 'supprimer':
            //var_dump($_POST['idVehicule']);
            //die();
            $vehiculeController->delete();
            break;

        default:
            header('Location:http://127.0.0.1/chauffeur/index.php?page=accueil');
            break;
    }

}

class vehiculeController{

    private $vehicule, $bdd;

    function __construct($bdd)
    {
        $this->vehicule = new Vehicule($bdd);
        $this->bdd = $bdd;
    }

    public function create(){
        //var_dump($_POST);
        //die();
        $this->vehicule->ajouterVehicule($_POST['model'], $_POST['immatriculation'], $_POST['couleur'], $_POST['nbplaces']);

        header('Location:http://127.0.0.1/chauffeur/index.php?page=listVehicule');            
    }

    public function delete(){
    
        $this->vehicule->supprimerVehicule($_POST['idVehicule']);

        header('Location:http://127.0.0.1/chauffeur/index.php?page=listVehicule');
    }
}
?>