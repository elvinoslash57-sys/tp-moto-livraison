<?php

use App\Controllers\{
    TourneeController,
    StatController,
    PanneController,
    SalaireController,
    ParametreController
};

// Page d'accueil
Flight::route('GET /', function () {
    Flight::render('accueil');
});

// Tournées
Flight::route('GET /tournees/nouvelle', [TourneeController::class, 'form']);
Flight::route('POST /tournees/nouvelle', [TourneeController::class, 'save']);
Flight::route('GET /jours', [TourneeController::class, 'jours']);

// Statistiques
Flight::route('GET /benefices', [StatController::class, 'benefices']);
Flight::route('GET /rentables', [StatController::class, 'rentables']);

// Pannes
Flight::route('GET /pannes', [PanneController::class, 'form']);
Flight::route('POST /pannes', [PanneController::class, 'save']);
Flight::route('GET /pannes/disponibles', [PanneController::class, 'disponibles']);
Flight::route('GET /pannes/taux', [PanneController::class, 'taux']);

// Salaires
Flight::route('GET /salaires', [SalaireController::class, 'index']);

// Paramètres
Flight::route('GET /parametres', [ParametreController::class, 'index']);
Flight::route('POST /parametres/versement', [ParametreController::class, 'saveVersement']);
Flight::route('POST /parametres/taux', [ParametreController::class, 'saveTaux']);