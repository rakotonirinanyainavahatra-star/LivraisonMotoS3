<?php
namespace App\Controllers;

use Flight;
use App\Models\LivraisonModel;

class SalaireController
{
    public function updateMinimum(string $id): void
    {
        $min = (string) Flight::request()->data->versement_minimum;
        if ($min === '' || !is_numeric($min) || (float) $min < 0) {
            Flight::halt(400, 'Versement minimum invalide');
        }
        (new LivraisonModel(Flight::db()))->updateVersementMinimum((int) $id, (float) $min);
        Flight::redirect('/list');
    }

    public function showTaux(): void
    {
        $m = new LivraisonModel(Flight::db());
        Flight::render('taux', ['taux' => $m->findAllTaux(), 'courant' => $m->findTauxA(date('Y-m-d'))]);
    }

    public function saveTaux(): void
    {
        $d = Flight::request()->data;
        $m = new LivraisonModel(Flight::db());
        $n = (string) $d->taux_normal;
        $r = (string) $d->taux_reduit;
        $date = (string) $d->date_effet ?: date('Y-m-d');

        if (!is_numeric($n) || !is_numeric($r) || $n < 0 || $n > 100 || $r < 0 || $r > 100) {
            Flight::render('taux', ['error' => 'Pourcentages entre 0 et 100.',
                'taux' => $m->findAllTaux(), 'courant' => $m->findTauxA(date('Y-m-d'))]);
            return;
        }
        $m->saveTaux($date, (float) $n / 100, (float) $r / 100);
        Flight::redirect('/taux');
    }

    public function showSalaires(): void
    {
        $date = (string) (Flight::request()->query->date ?? '');
        $m = new LivraisonModel(Flight::db());
        Flight::render('salaires', ['lignes' => $m->salairesJournaliers($date ?: null), 'date' => $date]);
    }
}