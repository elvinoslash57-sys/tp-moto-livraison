<?php
// Création de la base MySQL : php scripts/init_db.php
$host = 'localhost';
$dbname = 'app';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Le schéma crée la base (DROP/CREATE DATABASE + USE), puis les tables
    $pdo->exec(file_get_contents(__DIR__ . '/../database/schema.sql'));

    // Les données de test
    $pdo->exec(file_get_contents(__DIR__ . '/../database/data.sql'));

    echo "Base MySQL créée avec succès : $dbname\n";
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage() . "\n");
}
