<?php Flight::render('partials/header', ['titre' => 'Bénéfices (recette − carburant)']); ?>

<h2>Total par moto</h2>
<table>
    <thead><tr><th>Moto</th><th>Bénéfice (Ar)</th></tr></thead>
    <tbody>
    <?php foreach ($parMoto as $l): ?>
        <tr>
            <td><?= htmlspecialchars($l['immatriculation']) ?></td>
            <td class="num"><?= number_format((float)$l['benefice'], 0, ',', ' ') ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<h2>Total par jour</h2>
<table>
    <thead><tr><th>Date</th><th>Bénéfice (Ar)</th></tr></thead>
    <tbody>
    <?php foreach ($parJour as $l): ?>
        <tr>
            <td><?= htmlspecialchars($l['date_jour']) ?></td>
            <td class="num"><?= number_format((float)$l['benefice'], 0, ',', ' ') ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php Flight::render('partials/footer'); ?>
