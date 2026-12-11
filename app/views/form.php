<?php ob_start(); ?>
<?php $edition = isset($etudiant); ?>

<h1>Formulaire d'ajout tourner</h1>

<?php if (isset($error)): ?>
  <p style="color: red;"><?= $error ?></p>
<?php endif; ?>

<form method="post" action="">

  <p>
    <label>Debut de la tourner: <br>
      <input type="date" name="debut" required>
      <input type="time" name="temp" required>
    </label>
  </p>

  <p>
    <label>Fin de la tourner: <br>
      <input type="date" name="fin" required>
      <input type="time" name="temp" required>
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