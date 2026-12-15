<?php
// use App\Controllers\AuthController;
use App\Controllers\LivraisonController;
use App\Controllers\SalaireController;
// use App\Middlewares\AuthMiddleware;

// // Publiques
// Flight::route('GET /login',   [AuthController::class, 'showLogin']);
// Flight::route('POST /login',  [AuthController::class, 'login']);
// Flight::route('GET /logout',  [AuthController::class, 'logout']);

// // Protégées (connexion requise)
// Flight::group('', function () {
//     Flight::route('GET /',                      [EtudiantController::class, 'index']);
//     Flight::route('GET /etudiant/@id:[0-9]+',   [EtudiantController::class, 'show']);
//     Flight::route('POST /ajout',                [EtudiantController::class, 'add']);
//     Flight::route('GET /ajout',                 [EtudiantController::class, 'form']);
//     Flight::route('POST /ajout',                [EtudiantController::class, 'add']);
//     Flight::route('GET /etudiants/@id/modifier', [EtudiantController::class, 'edit']);
//     Flight::route('POST /modifier/@id:[0-9]+',  [EtudiantController::class, 'update']);
//     Flight::route('GET /supprimer/@id:[0-9]+',  [EtudiantController::class, 'delete']);

// }, [new AuthMiddleware()]);

Flight::route('GET /',  [LivraisonController::class, 'form']);
Flight::route('POST /', [LivraisonController::class, 'add']);

Flight::route('GET /list',  [LivraisonController::class, 'showMotos']);

Flight::route('POST /motos/@id:[0-9]+/minimum', [SalaireController::class, 'updateMinimum']);
Flight::route('GET /taux',  [SalaireController::class, 'showTaux']);
Flight::route('POST /taux', [SalaireController::class, 'saveTaux']);
Flight::route('GET /salaires', [SalaireController::class, 'showSalaires']);

Flight::route('GET /panne',  [LivraisonController::class, 'formPanne']);
Flight::route('POST /panne',  [LivraisonController::class, 'ajoutPanne']);

Flight::route('POST /dispo',  [LivraisonController::class, 'motoDispo']);
