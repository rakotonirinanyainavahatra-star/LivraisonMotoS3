<?php ob_start(); ?>

<h1>Saisie Panne</h1>

<?php if (!empty($error)): ?>
  <p style="color: red;"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form action="/panne" method="post">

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
      <label>Début de la tournée : <br>
        <input type="datetime-local" name="debut" required>
      </label>
    </p>

    <p>
      <label>Fin de la tournée : <br>
        <input type="datetime-local" name="fin" required>
      </label>
    </p>
    <button type="submit">Enregistrer</button>
</form>

<h1>Motos Disponibles</h1>

<form action="/dispo" method="post">
    <p>
        <label> Date: 
            <input type="date" name="date" required>
        </label>
        <button type="submit">Valider</button>
    </p>
</form>

<?php if (!empty($dispo)): ?>

  <ul>
    <?php foreach ($dispo as $m): ?>
      <li><?= htmlspecialchars($m['immatriculation']) ?></li>
    <?php endforeach; ?>
  </ul>
  
<?php elseif (!empty($date)): ?>
  <p>Aucune moto disponible pour cette date.</p>
<?php endif; ?>

<h1>Taux de panne par mois et par moto</h1>

<table border="1">
  <tr>
    <th>Mois</th>
    <th>Immatriculation</th>
    <th>Taux </th>
  </tr>
  <?php foreach ($taux as $t) {?>
    <tr>
    <td><?= htmlspecialchars($t['mois']) ?></td>
    <td><?= htmlspecialchars($t['immatriculation']) ?></td>
    <td><?= htmlspecialchars($t['taux_panne_pct']) ?> %</td>
    </tr>
  <?php }?>
</table>