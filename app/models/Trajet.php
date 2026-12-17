<?php
namespace App\Models;

class Trajet {
    public static function tous(): array {
        return \Flight::get('db')->query("SELECT * FROM trajet ORDER BY depot, zone")->fetchAll();
    }
}
