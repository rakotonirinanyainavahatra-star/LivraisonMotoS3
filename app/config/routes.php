<?php
use App\Controllers\AuthController;
use App\Controllers\EtudiantController;
use App\Middlewares\AuthMiddleware;

// Publiques
Flight::route('GET /login',   [AuthController::class, 'showLogin']);
Flight::route('POST /login',  [AuthController::class, 'login']);
Flight::route('GET /logout',  [AuthController::class, 'logout']);

// Protégées (connexion requise)
Flight::group('', function () {
    Flight::route('GET /',                      [EtudiantController::class, 'index']);
    Flight::route('GET /etudiant/@id:[0-9]+',   [EtudiantController::class, 'show']);
    Flight::route('POST /ajout',                [EtudiantController::class, 'add']);
    Flight::route('GET /ajout',                 [EtudiantController::class, 'form']);
    Flight::route('POST /ajout',                [EtudiantController::class, 'add']);
    Flight::route('GET /etudiants/@id/modifier', [EtudiantController::class, 'edit']);
    Flight::route('POST /modifier/@id:[0-9]+',  [EtudiantController::class, 'update']);
    Flight::route('GET /supprimer/@id:[0-9]+',  [EtudiantController::class, 'delete']);

}, [new AuthMiddleware()]);
