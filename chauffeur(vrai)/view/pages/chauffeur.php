<?php
include('controller/chauffeur/selectChauffeur.php');
?>
<div>
    <a class="waves-effect waves-light btn" href="index.php?page=ajouterChauffeur">Ajouter</a>
    <p>Chauffeur</p>
    <table>
        <thead>
            <tr>
                <th>id</th>
                <th>nom</th>
                <th>prenom</th>
                <th>age</th>
                <th>experience</th>
                <th>dispo</th>
                <th>action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($allChauffeurs as $chauffeur){?>
            <tr>
                <td><?php echo $chauffeur["ID"];?></td>
                <td><?php echo $chauffeur["Nom"];?></td>
                <td><?php echo $chauffeur["Prenom"];?></td>
                <td><?php echo $chauffeur["Age"];?></td>
                <td><?php echo $chauffeur["Experience"];?></td>
                <td>
                    <?php if($chauffeur["Disponibilite"] == 1){ ?>
                        <span class="badge green white-text">Disponible</span>
                    <?php }else{ ?>
                        <span class="badge red white-text">Indisponible</span>
                    <?php }; ?>
                </td>
                <td><form action="controller/chauffeur/chauffeurController.php" method="POST">
                    <input type="hidden" name="idChauffeur" value="<?php echo $chauffeur["ID"]?>">
                    <input type="hidden" name="action" value="supprimer">
                    <input type="submit" name="supprimer" value="supprimer">
                </form></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>