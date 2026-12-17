<?php Flight::render('partials/header', ['titre' => 'Déclarer une panne']); ?>
<form action="/pannes" method="POST">
    <div>
        <label for="moto_id">Moto :</label>
        <select name="moto_id" id="moto_id" required>
            <option value="">Choisir une moto</option>
            <?php foreach ($motos as $m): ?>
                <option value="<?= (int)$m['id'] ?>"><?= htmlspecialchars($m['immatriculation']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div>
        <label for="date_debut">Début de la panne :</label>
        <input type="date" name="date_debut" id="date_debut" required>
    </div>
    <div>
        <label for="date_fin">Fin de la panne :</label>
        <input type="date" name="date_fin" id="date_fin" required>
    </div>
    <button type="submit">Enregistrer la panne</button>
</form>
<?php Flight::render('partials/footer'); ?>
