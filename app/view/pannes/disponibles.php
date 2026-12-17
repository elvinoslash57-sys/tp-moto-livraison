<?php Flight::render('partials/header', ['titre' => 'Motos disponibles']); ?>
<form action="/pannes/disponibles" method="GET">
    <label for="date">Date :</label>
    <input type="date" name="date" id="date" value="<?= htmlspecialchars($date) ?>" required>
    <button type="submit">Afficher</button>
</form>
<h2>Motos disponibles le <?= htmlspecialchars($date) ?></h2>
<table>
    <thead><tr><th>Moto</th><th>Versement minimum (Ar)</th></tr></thead>
    <tbody>
    <?php foreach ($motos as $m): ?>
        <tr>
            <td><?= htmlspecialchars($m['immatriculation']) ?></td>
            <td class="num"><?= number_format((float)$m['versement_minimum'], 0, ',', ' ') ?></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$motos): ?><tr><td colspan="2">Aucune moto disponible.</td></tr><?php endif; ?>
    </tbody>
</table>
<?php Flight::render('partials/footer'); ?>
