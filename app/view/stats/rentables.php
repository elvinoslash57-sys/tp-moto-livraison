<?php Flight::render('partials/header', ['titre' => 'Tournées les plus rentables par jour']); ?>
<table>
    <thead>
        <tr><th>Date</th><th>Tournée n°</th><th>Moto</th><th>Livreur</th><th>Bénéfice (Ar)</th></tr>
    </thead>
    <tbody>
    <?php foreach ($lignes as $l): ?>
        <tr>
            <td><?= htmlspecialchars($l['date_jour']) ?></td>
            <td><?= (int)$l['tournee_id'] ?></td>
            <td><?= htmlspecialchars($l['immatriculation']) ?></td>
            <td><?= htmlspecialchars($l['livreur']) ?></td>
            <td class="num"><?= number_format((float)$l['benefice'], 0, ',', ' ') ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php Flight::render('partials/footer'); ?>
