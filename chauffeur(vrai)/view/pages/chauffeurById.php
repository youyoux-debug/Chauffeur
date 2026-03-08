<?php
include("controller/chauffeur/selectChauffeurById.php");

?>
<div>
    <h1>chauffeur by id</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prenom</th>
                <th>Age</th>
                <th>Experience</th>
                <th>Disponibilité</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($chauffeurById as $chauffeur){?>
            <tr>
                <td><?php echo $chauffeur["ID"]?></td>
                <td><?php echo $chauffeur["Nom"];?></td>
                <td><?php echo $chauffeur["Prenom"];?></td>
                <td><?php echo $chauffeur["Age"];?></td>
                <td><?php echo $chauffeur["Experience"];?></td>
                <td><?php echo $chauffeur["Disponibilite"];?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>