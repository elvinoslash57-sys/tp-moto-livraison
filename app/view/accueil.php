<?php Flight::render('partials/header', ['titre' => 'Moto Livraison']); ?>
<p>Coopérative de livraison à moto – Antananarivo.</p>
<ul>
    <li><a href="/tournees/nouvelle">Enregistrer une tournée</a></li>
    <li><a href="/jours">Liste par jour des motos et livreurs</a></li>
    <li><a href="/benefices">Bénéfice par moto et par jour</a></li>
    <li><a href="/rentables">Tournées les plus rentables par jour</a></li>
    <li><a href="/pannes">Déclarer une panne</a></li>
    <li><a href="/pannes/disponibles">Motos disponibles à une date</a></li>
    <li><a href="/pannes/taux">Taux de pannes par mois</a></li>
    <li><a href="/salaires">Salaire journalier des livreurs</a></li>
    <li><a href="/parametres">Versement minimum et taux de salaire</a></li>
</ul>
<?php Flight::render('partials/footer'); ?>
