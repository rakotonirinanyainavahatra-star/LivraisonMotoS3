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
}
