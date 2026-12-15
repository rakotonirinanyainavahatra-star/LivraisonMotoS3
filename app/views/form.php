<?php ob_start(); ?>

<h1>Ajouter une tournée</h1>

<?php if (!empty($error)): ?>
  <p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" action="">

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
    <label>Moto : <br>
      <select name="moto_id" required>
        <option value="">-- choisir --</option>
        <?php foreach ($motos as $m): ?>
          <option value="<?= (int) $m['id'] ?>"><?= htmlspecialchars($m['immatriculation']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </p>

  <p>
    <label>Livreur : <br>
      <select name="livreur_id" required>
        <option value="">-- choisir --</option>
        <?php foreach ($livreurs as $l): ?>
          <option value="<?= (int) $l['id'] ?>"><?= htmlspecialchars($l['nom']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </p>

  <p>
    <label>Zone : <br>
      <select name="zone_id" required>
        <option value="">-- choisir --</option>
        <?php foreach ($zones as $z): ?>
          <option value="<?= (int) $z['id'] ?>"><?= htmlspecialchars($z['nom']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </p>

  <p>
    <label>Dépôt : <br>
      <select name="depot_id" required>
        <option value="">-- choisir --</option>
        <?php foreach ($depots as $d): ?>
          <option value="<?= (int) $d['id'] ?>"><?= htmlspecialchars($d['nom']) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </p>

  <p>
    <label>Montant de la recette (frais de livraison encaissés) : <br>
      <input type="number" name="recette" min="0" step="any" required>
    </label>
  </p>

  <p>
    <label>Montant du carburant : <br>
      <input type="number" name="carburant" min="0" step="any" required>
    </label>
  </p>

  <button type="submit">Enregistrer</button>
</form>

<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>