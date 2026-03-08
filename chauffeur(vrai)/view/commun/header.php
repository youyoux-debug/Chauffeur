<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon super projet VTC</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
</head>
<body>
<nav>
    <div class="nav-wrapper">
      <a href="#" class="brand-logo">Logo</a>
      <ul id="nav-mobile" class="right hide-on-med-and-down">
        <li><a href="index.php?page=accueil">Accueil</a></li>
        <li><a href="index.php?page=chauffeur">Chauffeur</a></li>
        <li><a href="index.php?page=listVehicule">Vehicule</a></li>
        <li><a href="index.php?page=vehiculeById">VehiculeById</a></li>
        <li><a href="index.php?page=chauffeurById">ChauffeurById</a></li>
        <li><a href="index.php?page=listeUtilisateur">Utilisateurs</a></li>
        <?php 
            if(empty($_SESSION['user'])){ ?>
          <li><a href="index.php?page=connexionUtilisateur">Connexion</a></li>
        <?php
        }else{
        ?>
        <li><a href="index.php?page=deconnexion">Deconnexion</a></li>
        <?php }?>
      </ul>
    </div>
</nav>