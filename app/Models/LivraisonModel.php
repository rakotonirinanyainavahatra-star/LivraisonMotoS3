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

    public function findMotosDispo(string $date): array {
        // Accepte 'YYYY-MM-DD', 'YYYY-MM-DD HH:MM' ou 'YYYY-MM-DDTHH:MM'
        $date = str_replace('T', ' ', trim($date));
    
        if (strlen($date) === 10) {            // date seule : toute la journée
            $debut = $date . ' 00:00:00';
            $fin   = $date . ' 23:59:59';
        } else {                               // date + heure : un instant précis
            $debut = $fin = (strlen($date) === 16 ? $date . ':00' : $date);
        }
    
        $sql = "SELECT m.*
                FROM moto m
                WHERE NOT EXISTS (
                    SELECT 1 FROM panne p
                    WHERE p.moto_id = m.id
                      AND p.date_debut <= :fin1
                      AND (p.date_fin IS NULL OR p.date_fin >= :debut1)
                )
                AND NOT EXISTS (
                    SELECT 1
                    FROM tournee t
                    JOIN affectation a ON a.id = t.affectation_id
                    WHERE a.moto_id = m.id
                      AND t.date_debut <= :fin2
                      AND t.date_fin   >= :debut2
                )
                ORDER BY m.id";
        $st = $this->db->prepare($sql);
        $st->execute([
            ':debut1' => $debut, ':fin1' => $fin,
            ':debut2' => $debut, ':fin2' => $fin,
        ]);
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function tauxPanne() :array {

        $sql = " WITH RECURSIVE mois AS (
                    SELECT CAST(DATE_FORMAT(MIN(date_debut), '%Y-%m-01') AS DATETIME) AS debut_mois
                    FROM panne
                    UNION ALL
                    SELECT debut_mois + INTERVAL 1 MONTH
                    FROM mois
                    WHERE debut_mois + INTERVAL 1 MONTH <= (SELECT COALESCE(MAX(date_fin), NOW()) FROM panne)
                )
                SELECT
                    DATE_FORMAT(mo.debut_mois, '%Y-%m') AS mois,
                    m.immatriculation,
                    ROUND(
                        COALESCE(SUM(GREATEST(0, TIMESTAMPDIFF(SECOND,
                            GREATEST(p.date_debut, mo.debut_mois),
                            LEAST(COALESCE(p.date_fin, NOW()), mo.debut_mois + INTERVAL 1 MONTH)
                        ))), 0) / 86400 / 25 * 100
                    , 2) AS taux_panne_pct
                FROM mois mo
                CROSS JOIN moto m
                LEFT JOIN panne p
                       ON p.moto_id = m.id
                      AND p.date_debut < mo.debut_mois + INTERVAL 1 MONTH
                      AND COALESCE(p.date_fin, NOW()) > mo.debut_mois
                GROUP BY mo.debut_mois, m.id, m.immatriculation
                ORDER BY mo.debut_mois, m.id";

        return $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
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

    public function insertPanne(array $data): void
    {
        $st = $this->db->prepare('INSERT INTO panne (moto_id, date_debut, date_fin) VALUES (?,?,?)');
        $st->execute([$data['moto_id'], $data['date_debut'], $data['date_fin']]);
    }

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

public function findJournalier($date)
{
    $sql = 'SELECT m.immatriculation, l.nom AS livreur,
                   COUNT(t.id) AS nb_tournees,
                   COALESCE(SUM(t.recette), 0) AS recette,
                   COALESCE(SUM(t.carburant), 0) AS carburant
            FROM affectation a
            JOIN moto m ON m.id = a.moto_id
            JOIN livreur l ON l.id = a.livreur_id
            LEFT JOIN tournee t ON t.affectation_id = a.id
            WHERE a.date_jour = ?
            GROUP BY a.id, m.id, m.immatriculation, l.nom
            ORDER BY m.id';
    $st = $this->db->prepare($sql);
    $st->execute([$date]);
    return $st->fetchAll(PDO::FETCH_ASSOC);
}
}
