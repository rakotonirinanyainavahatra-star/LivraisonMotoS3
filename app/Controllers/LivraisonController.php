<?php
namespace App\Controllers;

use Flight;
use App\Models\LivraisonModel;

class LivraisonController
{
    // public function index(): void
    // {
    //     $model = new EtudiantModel(Flight::db());
    //     Flight::render('liste', ['etudiants' => $model->findAll()]);
    // }

    // // Flight transmet les paramètres d'URL sous forme de chaîne
    // public function show(string $id): void
    // {
    //     $model = new EtudiantModel(Flight::db());
    //     $etudiant = $model->find((int) $id);
    //     if ($etudiant === null) {
    //         Flight::notFound();
    //         return;
    //     }
    //     Flight::render('fiche', ['e' => $etudiant]);
    // }

    // public function edit(string $id): void
    // {
    //     $model = new EtudiantModel(Flight::db());
    //     $etudiant = $model->find((int) $id);

    //     if (!$etudiant) {
    //         Flight::halt(404, 'Étudiant introuvable');
    //     }

    //     Flight::render('form', ['etudiant' => $etudiant]);
    // }

    public function form() {
        $model = new LivraisonModel(Flight::db());
    
        Flight::render('form', [
            'motos'    => $model->findAllMoto(),
            'livreurs' => $model->findAllLivreur(),
            'zones'    => $model->findAllZone(),
            'depots'   => $model->findAllDepot(),
        ]);
    }

    public function showMotos() {
        $model = new LivraisonModel(Flight::db());
        $motos = $model->findAllMoto();

        Flight::render('list', ['motos' => $motos]);
    }

    // public function add(): void
    // {
    //     $data = Flight::request()->data;
    //     $model = new EtudiantModel(Flight::db());

    //     if (empty($data->nom) || empty($data->prenom) || empty($data->email) || empty($data->promo)) {
    //         Flight::render('form', ['error' => 'Tous les champs sont requis']);
    //         return;
    //     }

    //     $model->insert([
    //         'nom' => (string) $data->nom,
    //         'prenom' => (string) $data->prenom,
    //         'email' => (string) $data->email,
    //         'promo' => (string) $data->promo,
    //     ]);
    //     Flight::redirect('/');
    // }

    // public function update(string $id): void
    // {
    //     $data = Flight::request()->data;
    //     $model = new EtudiantModel(Flight::db());

    //     if (empty($data->nom) || empty($data->prenom) || empty($data->email) || empty($data->promo)) {
    //         Flight::render('form', ['error' => 'Tous les champs sont requis']);
    //         return;
    //     }

    //     $model->update((int) $id, [
    //         'nom' => (string) $data->nom,
    //         'prenom' => (string) $data->prenom,
    //         'email' => (string) $data->email,
    //         'promo' => (string) $data->promo,
    //     ]);
    //     Flight::redirect('/');
    // }

    // public function delete(string $id): void
    // {
    //     $model = new EtudiantModel(Flight::db());
    //     $model->delete((int) $id);
    //     Flight::redirect('/');
    // }
}
