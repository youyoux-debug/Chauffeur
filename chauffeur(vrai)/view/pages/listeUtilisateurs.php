<?php
INCLUDE('controller/utilisateur/selectUtilisateur.php');
?>


<?php 
    if(empty($_SESSION['user'])){ ?>
    <a class="waves-effect waves-light btn" href="index.php?page=inscription">Inscription</a>
<?php
}
?>
<div>
    <p>Liste utilisateurs</p>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prenom</th>
                <th>Email</th>
                <th>Password</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($utilisateurs as $utilisateur){?>
            <tr>
                <td><?php echo $utilisateur["ID"]?></td>
                <td><?php echo $utilisateur["Nom"];?></td>
                <td><?php echo $utilisateur["Prenom"];?></td>
                <td><?php echo $utilisateur["Email"];?></td>
                <td><?php echo $utilisateur["Passwrd"];?></td>
                <td><form action="controller/utilisateur/utilisateurController.php" method="POST">
                    <input type="hidden" name="idUtilisateur" value="<?php echo $utilisateur["ID"]?>">
                    <input type="hidden" name="action" value="supprimer">
                    <input type="submit" name="supprimer" value="supprimer">
                </form></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>