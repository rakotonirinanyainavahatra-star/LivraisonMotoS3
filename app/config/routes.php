<?php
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



/*
 * ROUTES DE L'APPLICATION
 * Format : Flight::route('METHODE /url', [Controller::class, 'methode']);
 */

// ------------------------------------------------------------
// TOURNÉES
// ------------------------------------------------------------

// GET /  : affiche le formulaire d'ajout d'une tournée
Flight::route('GET /',  [LivraisonController::class, 'form']);

// POST / : enregistre la tournée saisie dans le formulaire
Flight::route('POST /', [LivraisonController::class, 'add']);

// ------------------------------------------------------------
// MOTOS ET VERSEMENT MINIMUM
// ------------------------------------------------------------

// GET /list : liste des motos avec leur versement minimum (modifiable)
Flight::route('GET /list', [LivraisonController::class, 'showMotos']);

// POST /motos/@id/minimum : modifie le versement minimum de la moto @id
Flight::route('POST /motos/@id:[0-9]+/minimum', [SalaireController::class, 'updateMinimum']);

// ------------------------------------------------------------
// POURCENTAGES DU SALAIRE (historisés avec une date d'application)
// ------------------------------------------------------------

// GET /taux  : affiche le formulaire et l'historique des pourcentages
Flight::route('GET /taux',  [SalaireController::class, 'showTaux']);

// POST /taux : ajoute de nouveaux pourcentages à partir d'une date
Flight::route('POST /taux', [SalaireController::class, 'saveTaux']);

// ------------------------------------------------------------
// SALAIRES
// ------------------------------------------------------------

// GET /salaires        : salaire journalier de chaque livreur (tous les jours)
// GET /salaires?date=  : idem pour un seul jour (format AAAA-MM-JJ)
Flight::route('GET /salaires', [SalaireController::class, 'showSalaires']);

// ------------------------------------------------------------
// PANNES
// ------------------------------------------------------------

// GET /panne  : formulaire de saisie d'une panne + taux de panne par mois et par moto
Flight::route('GET /panne',  [LivraisonController::class, 'formPanne']);

// POST /panne : enregistre une panne (moto, début, fin)
Flight::route('POST /panne', [LivraisonController::class, 'ajoutPanne']);

// POST /dispo : liste les motos disponibles (ni en panne, ni en tournée) à une date
Flight::route('POST /dispo', [LivraisonController::class, 'motoDispo']);

// GET /journalier?date= : liste des motos et de leur livreur pour un jour donné
Flight::route('GET /journalier', [LivraisonController::class, 'showJournalier']);
