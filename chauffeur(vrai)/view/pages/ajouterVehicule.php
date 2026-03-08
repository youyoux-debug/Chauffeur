<h1>Ajouter Vehicule</h1>

<div class="row">
    <form class="col s12" method="POST" action="controller/vehicule/vehiculeController.php">
      <div class="row">
        <div class="input-field col s6">
          <input placeholder="écrire le modèle ici..." name="model" id="first_name" type="text" class="validate">
          <label for="first_name">Modèle</label>
        </div>
        <div class="input-field col s6">
          <input placeholder="écrire l'immatriculation ici..." name="immatriculation" type="text" class="validate">
          <label for="last_name">Immatriculation</label>
        </div>
      </div>
      <div class="row">
        <div class="input-field col s6">
          <input  id="disabled" name="couleur" type="text" class="validate">
          <label for="disabled">Couleur</label>
        </div>
        <div class="input-field col s6">
          <input  id="disabled" name="nbplaces" type="number" min="2" max="9" class="validate">
          <label for="disabled">Nombre places</label>
        </div>
        <input type="hidden" name="action" value="ajouter">
        <input type="submit" name="valider" value="valider">
    </form>
  </div>