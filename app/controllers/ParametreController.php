<?php
namespace App\Controllers;

use App\Models\{Moto, TauxSalaire};
use Flight;

class ParametreController {
    public static function index(): void {
        Flight::render('parametres/index', [
            'motos' => Moto::toutes(),
            'taux'  => TauxSalaire::tous(),
        ]);
    }

    public static function saveVersement(): void {
        $d = Flight::request()->data;
        Moto::setVersementMinimum((int)$d->moto_id, (float)$d->versement_minimum);
        Flight::redirect('/parametres');
    }

    public static function saveTaux(): void {
        $d = Flight::request()->data;
        TauxSalaire::ajouter($d->date_effet, (float)$d->taux_haut, (float)$d->taux_bas);
        Flight::redirect('/parametres');
    }
}
