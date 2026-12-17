<h1>Liste des tournées</h1>

<table border="1">
    <thead>
        <tr>
            <th>Date</th>
            <th>Moto</th>
            <th>Livreur</th>
            <th>Distance (km)</th>
            <th>Recette</th>
            <th>Carburant</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($lignes as $ligne): ?>
                <tr>
                    <td><?= htmlspecialchars($ligne['date_jour']) ?></td>
                    <td><?= htmlspecialchars($ligne['immatriculation']) ?></td>
                    <td><?= htmlspecialchars($ligne['livreur']) ?></td>
                    <td><?= $ligne['km_effectues'] ?></td>
                    <td><?= $ligne['recette'] ?></td>
                    <td><?= $ligne['carburant'] ?></td>
                </tr>
        <?php endforeach; ?>
    </tbody>
</table>