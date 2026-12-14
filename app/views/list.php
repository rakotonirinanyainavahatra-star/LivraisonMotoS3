<?php ob_start(); ?>
<h1>Liste des Motos</h1>

<?php if (empty($motos)): ?>
  <p>Aucune moto enregistrée.</p>
<?php else: ?>
  <table border="1" cellpadding="6">
    <thead>
      <tr>
        <th>ID</th>
        <th>Immatriculation</th>
        <th>Versement minimum (Ar)</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($motos as $m): ?>
        <tr>
          <td><?= (int) $m['id'] ?></td>
          <td><?= htmlspecialchars($m['immatriculation']) ?></td>
          <td><?= number_format((float) $m['versement_minimum'], 0, ',', ' ') ?></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>