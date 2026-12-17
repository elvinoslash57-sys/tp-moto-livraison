<?php
namespace App\Controllers;

use App\Models\Tournee;
use Flight;

class StatController {
    public static function benefices(): void {
        Flight::render('stats/benefices', [
            'parMoto' => Tournee::beneficeParMoto(),
            'parJour' => Tournee::beneficeParJour(),
        ]);
    }
    public static function rentables(): void {
        Flight::render('stats/rentables', ['lignes' => Tournee::plusRentablesParJour()]);
    }
}
