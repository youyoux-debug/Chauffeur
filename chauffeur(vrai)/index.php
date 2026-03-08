<?php 
session_start();
//ajout de l'header partt
include ('view/commun/header.php');



//debut du body

$page = isset($_GET['page']) ? $_GET['page'] : 'accueil';
switch($page){

    case 'accueil':
        include("view/pages/accueil.php");
        break;
    case 'chauffeur':
        include("view/pages/chauffeur.php");
        break;
    case 'listVehicule':
        include("view/pages/listVehicule.php");
        break;
    case 'vehiculeById':
        include("view/pages/vehiculebyid.php");
        break;
    case 'chauffeurById':
        include("view/pages/chauffeurById.php");
        break;
    case 'ajouterChauffeur':
        include("view/pages/ajouterChauffeur.php");
        break;
    case 'ajouterVehicule':
        include("view/pages/ajouterVehicule.php");
        break;
    case 'inscription':
        include("view/pages/inscription.php");
        break;
    case 'listeUtilisateur':
        include("view/pages/listeUtilisateurs.php");
        break;
    case 'connexionUtilisateur':
        include("view/pages/connexionUtilisateur.php");
        break;
    case 'deconnexion':
        session_destroy();
        include("view/pages/accueil.php");
        break;
    default :
        include("view/pages/accueil.php");
}


//fin du body


//ajout du footer partt
include ('view/commun/footer.php');

?>