<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre ?? 'Moto Livraison') ?></title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f5f6f8; color: #222; }
        nav { background: #1f2937; padding: 10px 20px; }
        nav a { color: #fff; text-decoration: none; margin-right: 16px; font-size: 14px; }
        nav a:hover { text-decoration: underline; }
        main { padding: 20px; max-width: 1000px; margin: auto; }
        table { border-collapse: collapse; background: #fff; margin-bottom: 24px; }
        th, td { border: 1px solid #ccc; padding: 6px 12px; text-align: left; }
        th { background: #e5e7eb; }
        td.num { text-align: right; }
        form div { margin-bottom: 10px; }
        label { display: inline-block; min-width: 160px; }
        fieldset { margin-bottom: 24px; background: #fff; }
        button { padding: 6px 14px; }
    </style>
</head>
<body>
<nav>
    <a href="/">Accueil</a>
    <a href="/tournees/nouvelle">Nouvelle tournée</a>
    <a href="/jours">Tournées par jour</a>
    <a href="/benefices">Bénéfices</a>
    <a href="/rentables">Plus rentables</a>
    <a href="/pannes">Pannes</a>
    <a href="/pannes/disponibles">Motos disponibles</a>
    <a href="/pannes/taux">Taux de pannes</a>
    <a href="/salaires">Salaires</a>
    <a href="/parametres">Paramètres</a>
</nav>
<main>
<h1><?= htmlspecialchars($titre ?? '') ?></h1>
