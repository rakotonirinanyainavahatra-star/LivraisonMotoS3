<?php
namespace App\Models;

use PDO;

/** Accès à la table etudiant : tout le SQL est ici. */
class LivraisonModel
{
    public function __construct(private PDO $db) {}

    public function findAllMoto(): array
    {
        $stmt = $this->db->query('SELECT * FROM moto ORDER BY id');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllDepot(): array{
        $stmt = $this->db->query('SELECT * FROM depot ORDER BY id');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllLivreur(): array{
        $stmt = $this->db->query('SELECT * FROM livreur ORDER BY id');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findAllZone(): array{
        $stmt = $this->db->query('SELECT * FROM zone ORDER BY id');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // public function findAll(): array
    // {
    //     return $this->db->query('SELECT * FROM etudiant ORDER BY nom')->fetchAll();
    // }

    // public function find(int $id): ?array
    // {
    //     $st = $this->db->prepare('SELECT * FROM etudiant WHERE id = ?');
    //     $st->execute([$id]);
    //     return $st->fetch() ?: null;
    // }

    // public function insert(array $data): void
    // {
    //     $st = $this->db->prepare('INSERT INTO etudiant (nom, prenom, email, promo) VALUES (?,?,?, ?)');
    //     $st->execute([$data['nom'], $data['prenom'], $data['email'], $data['promo']]);
    // }

    // public function update(int $id, array $data): void
    // {
    //     $st = $this->db->prepare('UPDATE etudiant SET nom = ?, prenom = ?, email = ?, promo = ? WHERE id = ?');
    //     $st->execute([$data['nom'], $data['prenom'], $data['email'], $data['promo'], $id]);
    // }

    // public function delete(int $id): void
    // {
    //     $st = $this->db->prepare('DELETE FROM etudiant WHERE id = ?');
    //     $st->execute([$id]);
    // }

    public function updateVersementMinimum(int $motoId, float $minimum): void
{
    $st = $this->db->prepare('UPDATE moto SET versement_minimum = ? WHERE id = ?');
    $st->execute([$minimum, $motoId]);
}

public function findAllTaux(): array
{
    return $this->db->query('SELECT * FROM salaire ORDER BY date_effet DESC')
                    ->fetchAll(PDO::FETCH_ASSOC);
}

public function findTauxA(string $date): ?array
{
    $st = $this->db->prepare('SELECT * FROM salaire WHERE date_effet <= ? ORDER BY date_effet DESC LIMIT 1');
    $st->execute([$date]);
    return $st->fetch(PDO::FETCH_ASSOC) ?: null;
}

public function saveTaux(string $dateEffet, float $normal, float $reduit): void
{
    $st = $this->db->prepare('SELECT id FROM salaire WHERE date_effet = ?');
    $st->execute([$dateEffet]);
    $id = $st->fetchColumn();
    if ($id) {
        $this->db->prepare('UPDATE salaire SET taux_normal = ?, taux_reduit = ? WHERE id = ?')
                 ->execute([$normal, $reduit, $id]);
    } else {
        $this->db->prepare('INSERT INTO salaire (date_effet, taux_normal, taux_reduit) VALUES (?,?,?)')
                 ->execute([$dateEffet, $normal, $reduit]);
    }
}

public function salairesJournaliers(?string $date = null): array
{
    $sql = 'SELECT a.id AS affectation_id, a.date_jour, l.nom AS livreur,
                   m.immatriculation, m.versement_minimum,
                   COALESCE(SUM(t.recette), 0) AS versement,
                   s.taux_normal, s.taux_reduit
            FROM affectation a
            JOIN livreur l ON l.id = a.livreur_id
            JOIN moto m ON m.id = a.moto_id
            LEFT JOIN tournee t ON t.affectation_id = a.id
            LEFT JOIN salaire s ON s.date_effet = (
                SELECT MAX(s2.date_effet) FROM salaire s2 WHERE s2.date_effet <= a.date_jour
            )';
    $params = [];
    if ($date) { $sql .= ' WHERE a.date_jour = ?'; $params[] = $date; }
    $sql .= ' GROUP BY a.id, a.date_jour, l.nom, m.immatriculation, m.versement_minimum,
                       s.taux_normal, s.taux_reduit
              ORDER BY a.date_jour DESC, l.nom';

    $st = $this->db->prepare($sql);
    $st->execute($params);
    $rows = $st->fetchAll(PDO::FETCH_ASSOC);

    foreach ($rows as &$r) {
        $v = (float) $r['versement'];
        $taux = $v >= (float) $r['versement_minimum'] ? (float) $r['taux_normal'] : (float) $r['taux_reduit'];
        $r['taux_applique'] = $taux;
        $r['salaire'] = $v * $taux;
    }
    unset($r);
    return $rows;
}
}
