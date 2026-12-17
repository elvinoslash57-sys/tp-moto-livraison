<?php
namespace App\Controllers;

use App\Models\Salaire;
use Flight;

class SalaireController {
    public static function index(): void {
        Flight::render('salaires/index', ['lignes' => Salaire::parJour()]);
    }
}
