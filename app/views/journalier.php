<?php ob_start(); ?>
<h1>Liste journalière des motos et livreurs</h1>

<form method="get" action="/journalier">
  <label>Date :
    <input type="date" name="date" value="<?= htmlspecialchars($date) ?>" required>
  </label>
  <button type="submit">Valider</button>
</form>

<?php if (!empty($liste)): ?>
  <table border="1" cellpadding="6">
    <tr>
      <th>Moto</th>
      <th>Livreur</th>
      <th>Nombre de tournées</th>
      <th>Recette</th>
      <th>Carburant</th>
    </tr>
    <?php foreach ($liste as $l): ?>
      <tr>
        <td><?= htmlspecialchars($l['immatriculation']) ?></td>
        <td><?= htmlspecialchars($l['livreur']) ?></td>
        <td><?= (int) $l['nb_tournees'] ?></td>
        <td><?= number_format($l['recette'], 0, ',', ' ') ?></td>
        <td><?= number_format($l['carburant'], 0, ',', ' ') ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php elseif ($date !== ''): ?>
  <p>Aucune affectation pour cette date.</p>
<?php endif; ?>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>