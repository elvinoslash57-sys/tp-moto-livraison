<?php
namespace App\Models;

class TauxSalaire {
    /** INSERT uniquement (jamais d'UPDATE) : les anciens salaires gardent leurs anciens taux. */
    public static function ajouter(string $dateEffet, float $haut, float $bas): void {
        $st = \Flight::get('db')->prepare(
            "INSERT INTO taux_salaire (date_effet, taux_haut, taux_bas) VALUES (:d, :h, :b)");
        $st->execute([':d' => $dateEffet, ':h' => $haut, ':b' => $bas]);
    }

    public static function tous(): array {
        return \Flight::get('db')->query("SELECT * FROM taux_salaire ORDER BY date_effet DESC")->fetchAll();
    }
}
