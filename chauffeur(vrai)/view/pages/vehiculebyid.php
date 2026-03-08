<?php
include("controller/vehicule/selectVehiculeById.php");

?>
<div>
    <h1>vehicule by id</h1>
    <table>
        <thead>
            <tr>
                <th>id</th>
                <th>modele</th>
                <th>matricule</th>
                <th>couleur</th>
                <th>nombre places</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($vehiculeById as $vehicule){?>
            <tr>
                <td><?php echo $vehicule["ID"]?></td>
                <td><?php echo $vehicule["model"];?></td>
                <td><?php echo $vehicule["immatriculation"];?></td>
                <td><?php echo $vehicule["couleur"];?></td>
                <td><?php echo $vehicule["nbplace"];?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>