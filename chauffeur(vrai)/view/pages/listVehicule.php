<?php
include("controller/vehicule/selectVehicule.php");
/*$vehicules =
    [
        [
            "id" => 1,
            "modele" => "tesla",
            "matricule" => "XV567FJ",
            "couleur" => "noir",
            "nbplaces" => 5
        ],
        [
            "id" => 2,
            "modele" => "tesla",
            "matricule" => "XV567FJ",
            "couleur" => "noir",
            "nbplaces" => 5
        ],
        [
            "id" => 3,
            "modele" => "tesla",
            "matricule" => "XV567FJ",
            "couleur" => "noir",
            "nbplaces" => 5
        ],
        [
            "id" => 4,
            "modele" => "tesla",
            "matricule" => "XV567FJ",
            "couleur" => "noir",
            "nbplaces" => 5
        ],
        [
            "id" => 5,
            "modele" => "tesla",
            "matricule" => "XV567FJ",
            "couleur" => "noir",
            "nbplaces" => 5
        ],
    ];
*/
//var_dump($chauffeurs);
?>
<a class="waves-effect waves-light btn" href="index.php?page=ajouterVehicule">Ajouter</a>
<div>
    <p>vehicules</p>
    <table>
        <thead>
            <tr>
                <th>id</th>
                <th>modele</th>
                <th>matricule</th>
                <th>couleur</th>
                <th>nombre places</th>
                <th>action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($allVehicules as $vehicule){?>
            <tr>
                <td><?php echo $vehicule["ID"]?></td>
                <td><?php echo $vehicule["model"];?></td>
                <td><?php echo $vehicule["immatriculation"];?></td>
                <td><?php echo $vehicule["couleur"];?></td>
                <td><?php echo $vehicule["nbplace"];?></td>
                <td><form action="controller/vehicule/vehiculeController.php" method="POST">
                    <input type="hidden" name="idVehicule" value="<?php echo $vehicule["ID"]?>">
                    <input type="hidden" name="action" value="supprimer">
                    <input type="submit" name="supprimer" value="supprimer">
                </form></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>