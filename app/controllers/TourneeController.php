<?php
namespace App\Controllers;

use App\Models\{Tournee, Trajet, Moto, Livreur};
use Flight;

class TourneeController {
    public static function form(): void {
        Flight::render('tournees/form', [
            'trajets'  => Trajet::tous(),
            'motos'    => Moto::toutes(),
            'livreurs' => Livreur::tous(),
        ]);
    }

    public static function save(): void {
        $d = Flight::request()->data;
        Tournee::creer(
            (int)$d->moto_id, (int)$d->livreur_id, (int)$d->trajet_id,
            str_replace('T', ' ', $d->debut),     // datetime-local envoie "2026-12-01T08:00"
            str_replace('T', ' ', $d->fin),
            (float)$d->recette, (float)$d->carburant
        );
        Flight::redirect('/jours');
    }

    public static function jours(): void {
        Flight::render('tournees/jours', ['lignes' => Tournee::parJour()]);
    }
}
