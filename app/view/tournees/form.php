<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle tournée</title>
</head>

<body>

    <h2>Enregistrement d'une tournée</h2>

    <form action="/tournees/nouvelle" method="POST">

        <!-- Sélection de la moto -->
        <div>
            <label for="moto_id">Moto :</label>

            <select name="moto_id" id="moto_id" required>
                <option value="">Choisir une moto</option>

                <?php foreach ($motos as $moto): ?>
                    <option value="<?= (int)$moto['id'] ?>">
                        <?= htmlspecialchars($moto['immatriculation']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <!-- Sélection du livreur -->
        <div>
            <label for="livreur_id">Livreur :</label>

            <select name="livreur_id" id="livreur_id" required>
                <option value="">Choisir un livreur</option>

                <?php foreach ($livreurs as $livreur): ?>
                    <option value="<?= (int)$livreur['id'] ?>">
                        <?= htmlspecialchars($livreur['nom']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <!-- Sélection du trajet -->
        <div>
            <label for="trajet_id">Trajet :</label>

            <select name="trajet_id" id="trajet_id" required>
                <option value="">Choisir un trajet</option>

                <?php foreach ($trajets as $trajet): ?>
                    <option value="<?= (int)$trajet['id'] ?>">
                        <?= htmlspecialchars($trajet['depot'] . ' → ' . $trajet['zone']) ?>
                        (<?= htmlspecialchars($trajet['distance_km']) ?> km)
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <!-- Date de début -->
        <div>
            <label for="debut">Date et heure de début :</label>

            <input
                type="datetime-local"
                name="debut"
                id="debut"
                required
            >
        </div>

        <!-- Date de fin -->
        <div>
            <label for="fin">Date et heure de fin :</label>

            <input
                type="datetime-local"
                name="fin"
                id="fin"
                required
            >
        </div>

        <!-- Recette -->
        <div>
            <label for="recette">Recette (Ar) :</label>

            <input
                type="number"
                name="recette"
                id="recette"
                min="0"
                step="0.01"
                required
            >
        </div>

        <!-- Carburant -->
        <div>
            <label for="carburant">Carburant (Ar) :</label>

            <input
                type="number"
                name="carburant"
                id="carburant"
                min="0"
                step="0.01"
                required
            >
        </div>

        <button type="submit">
            Enregistrer la tournée
        </button>

    </form>

</body>
</html>