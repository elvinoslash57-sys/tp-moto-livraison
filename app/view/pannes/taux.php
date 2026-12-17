<?php Flight::render('partials/header', ['titre' => 'Taux de pannes par mois']); ?>
<form action="/pannes/taux" method="GET">
    <label for="mois">Mois :</label>
    <input type="month" name="mois" id="mois" value="<?= htmlspecialchars($mois) ?>" required>
    <button type="submit">Afficher</button>
</form>
<h2>Mois : <?= htmlspecialchars($mois) ?> (base : 25 jours de travail)</h2>
<table>
    <thead><tr><th>Moto</th><th>Jours de panne</th><th>Taux de panne</th></tr></thead>
    <tbody>
    <?php foreach ($lignes as $l): ?>
        <tr>
            <td><?= htmlspecialchars($l['immatriculation']) ?></td>
            <td class="num"><?= (float)$l['jours_panne'] ?></td>
            <td class="num"><?= (float)$l['taux_panne_pct'] ?> %</td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php Flight::render('partials/footer'); ?>
