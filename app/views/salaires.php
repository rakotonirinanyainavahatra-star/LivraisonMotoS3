<?php ob_start(); ?>
<h1>Salaire journalier des livreurs</h1>
<form method="get" action="/salaires">
  <input type="date" name="date" value="<?= htmlspecialchars($date) ?>">
  <button type="submit">Filtrer</button> <a href="/salaires">Tout afficher</a>
</form>

<table>
  <tr><th>Date</th><th>Livreur</th><th>Moto</th><th>Versement</th><th>Minimum</th><th>Taux</th><th>Salaire (Ar)</th></tr>
  <?php foreach ($lignes as $l): ?>
    <tr>
      <td><?= htmlspecialchars($l['date_jour']) ?></td>
      <td><?= htmlspecialchars($l['livreur']) ?></td>
      <td><?= htmlspecialchars($l['immatriculation']) ?></td>
      <td><?= number_format((float) $l['versement'], 0, ',', ' ') ?></td>
      <td><?= number_format((float) $l['versement_minimum'], 0, ',', ' ') ?></td>
      <td><?= $l['taux_applique'] * 100 ?> %</td>
      <td><strong><?= number_format($l['salaire'], 0, ',', ' ') ?></strong></td>
    </tr>
  <?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>