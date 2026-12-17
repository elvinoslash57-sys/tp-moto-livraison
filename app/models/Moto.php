<?php
namespace App\Models;

class Moto {
    public static function toutes(): array {
        return \Flight::get('db')->query("SELECT * FROM moto ORDER BY immatriculation")->fetchAll();
    }
    public static function setVersementMinimum(int $motoId, float $montant): void {
        $st = \Flight::get('db')->prepare("UPDATE moto SET versement_minimum = :m WHERE id = :id");
        $st->execute([':m' => $montant, ':id' => $motoId]);
    }

    
}
