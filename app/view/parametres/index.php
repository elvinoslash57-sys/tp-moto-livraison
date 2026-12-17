<?php Flight::render('partials/header', ['titre' => 'Paramètres']); ?>

<fieldset>
    <legend>Versement minimum par moto</legend>
    <table>
        <thead><tr><th>Moto</th><th>Versement minimum actuel (Ar)</th></tr></thead>
        <tbody>
        <?php foreach ($motos as $m): ?>
            <tr>
                <td><?= htmlspecialchars($m['immatriculation']) ?></td>
                <td class="num"><?= number_format((float)$m['versement_minimum'], 0, ',', ' ') ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <form action="/parametres/versement" method="POST">
        <div>
            <label for="moto_id">Moto :</label>
            <select name="moto_id" id="moto_id" required>
                <?php foreach ($motos as $m): ?>
                    <option value="<?= (int)$m['id'] ?>"><?= htmlspecialchars($m['immatriculation']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div>
            <label for="versement_minimum">Nouveau minimum (Ar) :</label>
            <input type="number" name="versement_minimum" id="versement_minimum" min="0" step="0.01" required>
        </div>
        <button type="submit">Enregistrer</button>
    </form>
</fieldset>

<fieldset>
    <legend>Taux de salaire (historisés : les anciens salaires ne changent pas)</legend>
    <?php if (!empty($taux)): ?>
    <table>
        <thead><tr><th>En vigueur depuis</th><th>Taux haut (≥ min.)</th><th>Taux bas (&lt; min.)</th></tr></thead>
        <tbody>
        <?php foreach ($taux as $t): ?>
            <tr>
                <td><?= htmlspecialchars($t['date_effet']) ?></td>
                <td class="num"><?= (float)$t['taux_haut'] ?> %</td>
                <td class="num"><?= (float)$t['taux_bas'] ?> %</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
    <form action="/parametres/taux" method="POST">
        <div>
            <label for="date_effet">Date d'effet :</label>
            <input type="date" name="date_effet" id="date_effet" required>
        </div>
        <div>
            <label for="taux_haut">Taux haut (%) :</label>
            <input type="number" name="taux_haut" id="taux_haut" min="0" max="100" step="0.01" value="25" required>
        </div>
        <div>
            <label for="taux_bas">Taux bas (%) :</label>
            <input type="number" name="taux_bas" id="taux_bas" min="0" max="100" step="0.01" value="8" required>
        </div>
        <button type="submit">Ajouter ces taux</button>
    </form>
</fieldset>

<?php Flight::render('partials/footer'); ?>
