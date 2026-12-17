<?php

// Chargement de Composer et de FlightPHP
require __DIR__ . '/../../vendor/autoload.php';

// Connexion à la base MySQL
$host = 'localhost';
$dbname = 'app';
$username = 'root';
$password = '';

$pdo = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $username,
    $password
);

// Configuration PDO
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

// Mise à disposition de PDO dans Flight
Flight::set('db', $pdo);

// Configuration du dossier des vues
Flight::set('flight.views.path', __DIR__ . '/../view');

// Chargement des routes
require __DIR__ . '/routes.php';
