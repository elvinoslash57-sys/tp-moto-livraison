<?php
namespace App\Models;

class Livreur {
    public static function tous(): array {
        return \Flight::get('db')->query("SELECT * FROM livreur ORDER BY nom")->fetchAll();
    }
}
