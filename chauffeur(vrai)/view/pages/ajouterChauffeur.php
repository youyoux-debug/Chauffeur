<h1>Ajouter Chauffeur</h1>

<div class="row">
    <form class="col s12" method="POST" action="controller/chauffeur/chauffeurController.php">
      <div class="row">
        <div class="input-field col s6">
          <input placeholder="écrire le nom ici..." name="nom" id="first_name" type="text" class="validate" required>
          <label for="first_name">Nom</label>
        </div>
        <div class="input-field col s6">
          <input placeholder="écrire le prénom ici..." name="prenom" type="text" class="validate" required>
          <label for="last_name">Prénom</label>
        </div>
      </div>
      <div class="row">
        <div class="input-field col s6">
          <input  id="disabled" name="age" type="number" class="validate" required>
          <label for="disabled">Age</label>
        </div>
        <div class="input-field col s6">
          <input  id="disabled" name="exp" type="number" class="validate" required>
          <label for="disabled">Experience</label>
        </div>
      </div>
      <div class="row">
        <div class="input-field col s12">
          <p>
            <label>
              <input type="checkbox" name="dispo" value="1" checked />
              <span>Disponible</span>
            </label>
          </p>
        </div>
      </div>
        <input type="hidden" name="action" value="ajouter">
        <input type="submit" name="valider" value="valider">
    </form>
  </div>