-- insert_data.sql : jeu de données de test (à lancer après create_tables.sql)
 
USE livraison;
 
-- 4 livreurs
INSERT INTO livreur (id, nom) VALUES
(1, 'Rakoto Andry'),
(2, 'Rabe Mialy'),
(3, 'Randria Tiana'),
(4, 'Razafy Hery');
 
-- 4 motos
INSERT INTO moto (id, immatriculation, versement_minimum) VALUES
(1, '1234 TAA', 40000),
(2, '5678 TBB', 45000),
(3, '9012 TCC', 35000),
(4, '3456 TDD', 38000);
 
-- 2 dépôts
INSERT INTO depot (id, nom) VALUES
(1, 'Dépôt Ankorondrano'),
(2, 'Dépôt Analakely');
 
-- 5 zones
INSERT INTO zone (id, nom) VALUES
(1, 'Analakely'),
(2, 'Ivandry'),
(3, 'Ambohijatovo'),
(4, 'Itaosy'),
(5, 'Ankadifotsy');
 
-- Distances par couple (dépôt, zone)
INSERT INTO distance (id, depot_id, zone_id, distance_km) VALUES
(1, 1, 1, 6.5),   -- Ankorondrano -> Analakely
(2, 1, 2, 4.0),   -- Ankorondrano -> Ivandry
(3, 1, 3, 8.0),   -- Ankorondrano -> Ambohijatovo
(4, 1, 4, 14.0),  -- Ankorondrano -> Itaosy
(5, 2, 1, 1.5),   -- Analakely -> Analakely
(6, 2, 2, 7.0),   -- Analakely -> Ivandry
(7, 2, 4, 12.0),  -- Analakely -> Itaosy
(8, 2, 5, 3.5);   -- Analakely -> Ankadifotsy
 
-- Pourcentages du salaire
INSERT INTO salaire (date_effet, taux_normal, taux_reduit) VALUES
('2026-01-01', 0.25, 0.08);
 
-- Affectations (une moto et un livreur par jour, fixes pour la journée)
-- Cas particulier : un même livreur utilise des motos différentes selon les jours
--   Livreur 1 : moto 1 (02/11), moto 2 (03/11), moto 4 (01/12), moto 2 (08/12)
--   Livreur 2 : moto 2 (02/11), moto 1 (03/11), moto 1 (30/11 et 01/12), moto 3 (08/12)
INSERT INTO affectation (id, date_jour, moto_id, livreur_id) VALUES
(1,  '2026-11-02', 1, 1),
(2,  '2026-11-02', 2, 2),
(3,  '2026-11-02', 3, 3),
(4,  '2026-11-02', 4, 4),
(5,  '2026-11-03', 1, 2),
(6,  '2026-11-03', 2, 1),
(7,  '2026-11-03', 3, 3),
(8,  '2026-11-16', 1, 1),
(9,  '2026-11-16', 3, 4),
(10, '2026-11-16', 4, 3),
(11, '2026-11-30', 1, 2),
(12, '2026-11-30', 2, 4),
(13, '2026-12-01', 1, 2),
(14, '2026-12-01', 4, 1),
(15, '2026-12-02', 2, 3),
(16, '2026-12-08', 1, 4),
(17, '2026-12-08', 3, 2),
(18, '2026-12-08', 2, 1);
 
-- Tournées : plusieurs par jour et par affectation, réparties sur novembre et décembre 2026
-- (affectation_id, distance_id, début, fin, recette, carburant)
INSERT INTO tournee (affectation_id, distance_id, date_debut, date_fin, recette, carburant) VALUES
-- 02/11 : moto 1 (minimum 40000) -> total 85000
(1, 1, '2026-11-02 08:00:00', '2026-11-02 10:30:00', 28000, 4000),
(1, 2, '2026-11-02 11:00:00', '2026-11-02 13:00:00', 22000, 3000),
(1, 4, '2026-11-02 14:00:00', '2026-11-02 17:00:00', 35000, 7000),
-- 02/11 : moto 2 (minimum 45000) -> total 33000, sous le minimum
(2, 5, '2026-11-02 08:30:00', '2026-11-02 11:00:00', 15000, 1500),
(2, 6, '2026-11-02 12:00:00', '2026-11-02 15:00:00', 18000, 3500),
-- 02/11 : moto 3 (minimum 35000) -> total 56000
(3, 3, '2026-11-02 09:00:00', '2026-11-02 12:00:00', 30000, 4000),
(3, 7, '2026-11-02 13:00:00', '2026-11-02 16:00:00', 26000, 6000),
-- 02/11 : moto 4 (minimum 38000) -> total 60000
(4, 2, '2026-11-02 08:00:00', '2026-11-02 10:00:00', 20000, 2500),
(4, 2, '2026-11-02 10:30:00', '2026-11-02 12:30:00', 19000, 2500),
(4, 1, '2026-11-02 14:00:00', '2026-11-02 16:00:00', 21000, 3200),
-- 03/11 : moto 1 -> total 70000
(5, 3, '2026-11-03 08:00:00', '2026-11-03 11:00:00', 32000, 4500),
(5, 4, '2026-11-03 12:00:00', '2026-11-03 15:00:00', 38000, 7000),
-- 03/11 : moto 2 -> total 39000, sous le minimum
(6, 7, '2026-11-03 09:00:00', '2026-11-03 12:00:00', 30000, 5800),
(6, 5, '2026-11-03 13:00:00', '2026-11-03 14:30:00', 9000, 1000),
-- 03/11 : moto 3 -> total 77000
(7, 1, '2026-11-03 08:00:00', '2026-11-03 10:00:00', 22000, 3000),
(7, 2, '2026-11-03 10:30:00', '2026-11-03 13:00:00', 21000, 2800),
(7, 4, '2026-11-03 14:00:00', '2026-11-03 17:00:00', 34000, 7000),
-- 16/11 : moto 1 -> total 51000
(8, 1, '2026-11-16 08:00:00', '2026-11-16 10:30:00', 24000, 3200),
(8, 3, '2026-11-16 11:00:00', '2026-11-16 13:30:00', 27000, 4300),
-- 16/11 : moto 3 -> total 36000
(9, 7, '2026-11-16 08:30:00', '2026-11-16 11:30:00', 28000, 5800),
(9, 5, '2026-11-16 12:30:00', '2026-11-16 14:30:00', 8000, 900),
-- 16/11 : moto 4 -> total 50000
(10, 4, '2026-11-16 09:00:00', '2026-11-16 12:00:00', 33000, 6800),
(10, 2, '2026-11-16 13:00:00', '2026-11-16 15:00:00', 17000, 2400),
-- 30/11 : moto 1 -> total 70000
(11, 2, '2026-11-30 08:00:00', '2026-11-30 10:00:00', 19000, 2400),
(11, 1, '2026-11-30 10:30:00', '2026-11-30 13:00:00', 25000, 3300),
(11, 3, '2026-11-30 14:00:00', '2026-11-30 16:30:00', 26000, 4200),
-- 30/11 : moto 2 -> total 52000
(12, 4, '2026-11-30 08:00:00', '2026-11-30 11:00:00', 36000, 6900),
(12, 6, '2026-11-30 12:00:00', '2026-11-30 14:00:00', 16000, 3300),
-- 01/12 : moto 1 -> total 52000
(13, 3, '2026-12-01 08:00:00', '2026-12-01 10:30:00', 29000, 4300),
(13, 1, '2026-12-01 11:30:00', '2026-12-01 14:00:00', 23000, 3200),
-- 01/12 : moto 4 (minimum 38000) -> total 37000, sous le minimum
(14, 7, '2026-12-01 08:30:00', '2026-12-01 11:30:00', 27000, 5800),
(14, 5, '2026-12-01 13:00:00', '2026-12-01 15:00:00', 10000, 1000),
-- 02/12 : moto 2 -> total 70000
(15, 1, '2026-12-02 08:00:00', '2026-12-02 10:00:00', 22000, 3100),
(15, 3, '2026-12-02 10:30:00', '2026-12-02 13:00:00', 28000, 4200),
(15, 2, '2026-12-02 14:00:00', '2026-12-02 16:00:00', 20000, 2400),
-- 08/12 : moto 1 -> total 51000
(16, 4, '2026-12-08 09:00:00', '2026-12-08 12:00:00', 37000, 6900),
(16, 8, '2026-12-08 13:00:00', '2026-12-08 15:00:00', 14000, 1700),
-- 08/12 : moto 3 -> total 50000
(17, 6, '2026-12-08 08:00:00', '2026-12-08 10:00:00', 17000, 3300),
(17, 8, '2026-12-08 10:30:00', '2026-12-08 12:30:00', 12000, 1800),
(17, 7, '2026-12-08 14:00:00', '2026-12-08 17:00:00', 21000, 4800),
-- 08/12 : moto 2 -> total 45000, égal au minimum
(18, 3, '2026-12-08 08:00:00', '2026-12-08 10:30:00', 27000, 4400),
(18, 2, '2026-12-08 11:00:00', '2026-12-08 13:00:00', 18000, 2400);
 
-- Pannes (aucune tournée n'a lieu sur une moto pendant sa panne)
INSERT INTO panne (moto_id, date_debut, date_fin) VALUES
(2, '2026-11-10 09:00:00', '2026-11-10 15:00:00'),  -- courte, dans un seul mois
(3, '2026-11-29 08:00:00', '2026-12-02 17:00:00'),  -- à cheval sur novembre et décembre
(1, '2026-12-05 10:00:00', '2026-12-06 18:00:00');
 

 WITH RECURSIVE mois AS (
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
ORDER BY mo.debut_mois, m.id;