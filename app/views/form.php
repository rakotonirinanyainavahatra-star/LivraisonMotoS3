<?php ob_start(); ?>

<h1>Formulaire d'ajout tourner</h1>

<?php if (isset($error)): ?>
  <p style="color: red;"><?= $error ?></p>
<?php endif; ?>

<form method="post" action="/">

  <p>
    <label>Début de la tournée : <br>
      <input type="date" name="debut" required>
      <input type="time" name="heure_debut" required>
    </label>
  </p>

  <p>
    <label>Fin de la tournée : <br>
      <input type="date" name="fin" required>
      <input type="time" name="heure_fin" required>
    </label>
  </p>

  <p>
    <label>Montant de la recette: <br>
      <input type="number" name="recette" required>
    </label>
  </p>
  <p>
    <label>Montant du Carburant: <br>
      <input type="number" name="carburant" required>
    </label>
  </p>
  
  <button type="submit">Enregistrer</button>
</form>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>