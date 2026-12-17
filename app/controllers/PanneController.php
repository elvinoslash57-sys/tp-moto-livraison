<?php
namespace App\Controllers;

use App\Models\{Panne, Moto};
use Flight;

class PanneController {
    public static function form(): void {
        Flight::render('pannes/index', ['motos' => Moto::toutes()]);
    }

    public static function save(): void {
        $d = Flight::request()->data;
        Panne::creer((int)$d->moto_id, $d->date_debut, $d->date_fin);
        Flight::redirect('/pannes');
    }

    public static function disponibles(): void {
        $date = Flight::request()->query->date ?: date('Y-m-d');
        Flight::render('pannes/disponibles', ['date' => $date, 'motos' => Panne::motosDisponibles($date)]);
    }

    public static function taux(): void {
        $mois = Flight::request()->query->mois ?: date('Y-m');
        Flight::render('pannes/taux', ['mois' => $mois, 'lignes' => Panne::tauxMensuel($mois)]);
    }
}
