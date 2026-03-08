<div class="row">
    <form class="col s12" method="POST" action="controller/utilisateur/utilisateurController.php">
      <div class="row">
        <div class="input-field col s12">
          <input id="disabled" type="text" name="email" class="validate">
          <label for="disabled">Email</label>
        </div>
      </div>
      <div class="row">
        <div class="input-field col s12">
          <input id="password" type="password" name="mdp" class="validate">
          <label for="password">Password</label>
        </div>
      </div>
        <input type="hidden" name="action" value="connexion">
        <input type="submit" name="valider" value="valider">
    </form>
  </div>