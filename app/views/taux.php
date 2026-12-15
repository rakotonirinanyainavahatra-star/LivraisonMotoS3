<?php ob_start(); ?>
<h1>Pourcentages du salaire</h1>
<?php if (!empty($error)): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>

<form method="post" action="/taux">
  <p><label>Si versement ≥ minimum (%) :<br>
    <input type="number" name="taux_normal" min="0" max="100" step="any" required
           value="<?= !empty($courant) ? $courant['taux_normal'] * 100 : 25 ?>"></label></p>
  <p><label>Si versement &lt; minimum (%) :<br>
    <input type="number" name="taux_reduit" min="0" max="100" step="any" required
           value="<?= !empty($courant) ? $courant['taux_reduit'] * 100 : 8 ?>"></label></p>
  <p><label>Applicable à partir du :<br>
    <input type="date" name="date_effet" value="<?= date('Y-m-d') ?>" required></label></p>
  <button type="submit">Enregistrer</button>
</form>

<h2>Historique</h2>
<table>
  <tr><th>Depuis le</th><th>Normal</th><th>Réduit</th></tr>
  <?php foreach ($taux as $t): ?>
    <tr><td><?= htmlspecialchars($t['date_effet']) ?></td>
        <td><?= $t['taux_normal'] * 100 ?> %</td>
        <td><?= $t['taux_reduit'] * 100 ?> %</td></tr>
  <?php endforeach; ?>
</table>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>