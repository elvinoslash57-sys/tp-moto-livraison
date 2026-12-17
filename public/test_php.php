<?php

require __DIR__ . '/../vendor/autoload.php';

echo "Composer chargé !<br>";

echo "Pilotes PDO : ";
var_dump(PDO::getAvailableDrivers());

try {
    $pdo = new PDO("mysql:host=localhost;dbname=app;charset=utf8mb4", "root", "");
    echo "<br>Connexion MySQL réussie !";
} catch (PDOException $e) {
    echo $e->getMessage();
}
