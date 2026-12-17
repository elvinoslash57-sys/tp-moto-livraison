<?php Flight::render('partials/header', ['titre' => 'Salaire journalier des livreurs']); ?>
<table>
    <thead>
        <tr>
            <th>Date</th><th>Livreur</th><th>Moto</th>
            <th>Versement (Ar)</th><th>Versement min. (Ar)</th><th>Taux</th><th>Salaire (Ar)</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($lignes as $l): ?>
        <tr>
            <td><?= htmlspecialchars($l['date_jour']) ?></td>
            <td><?= htmlspecialchars($l['nom']) ?></td>
            <td><?= htmlspecialchars($l['immatriculation']) ?></td>
            <td class="num"><?= number_format((float)$l['verse'], 0, ',', ' ') ?></td>
            <td class="num"><?= number_format((float)$l['versement_minimum'], 0, ',', ' ') ?></td>
            <td class="num"><?= (float)$l['taux'] ?> %</td>
            <td class="num"><?= number_format((float)$l['salaire'], 0, ',', ' ') ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php Flight::render('partials/footer'); ?>
