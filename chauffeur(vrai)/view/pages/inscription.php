<div class="row">
    <form class="col s12" method="POST" action="controller/utilisateur/utilisateurController.php">
      <div class="row">
        <div class="input-field col s6">
          <input id="first_name" type="text" name="nom" class="validate">
          <label for="first_name">Nom</label>
        </div>
        <div class="input-field col s6">
          <input id="last_name" type="text" name="prenom" class="validate">
          <label for="last_name">Prenom</label>
        </div>
      </div>
      <div class="row">
        <div class="input-field col s12">
          <input id="disabled" type="text" name="email" class="validate">
          <label for="disabled">Email</label>
        </div>
      </div>
      <div class="row">
        <div class="input-field col s12">
          <input id="password" type="password" name="passw" class="validate">
          <label for="password">Password</label>
        </div>
      </div>
        <input type="hidden" name="action" value="ajouter">
        <input type="submit" name="valider" value="valider">
    </form>
  </div>


