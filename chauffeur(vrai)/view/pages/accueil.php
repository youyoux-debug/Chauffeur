<div>
    <h1>Accueil</h1>

    <?php 
     if(!empty($_SESSION['user'])){
        echo $_SESSION['user']['Nom'];
     }else{

     }
    ?>
</div>