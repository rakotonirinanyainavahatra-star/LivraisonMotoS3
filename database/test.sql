-- requetes_benefices.sql : bénéfices et rentabilité (MySQL / MariaDB)
-- bénéfice = recette - carburant
 
USE livraison;
 
-- 1. Liste par jour des motos et du livreur correspondant
--    1.a kilomètres effectués, 1.b montant recette, 1.c montant carburant
--    (LEFT JOIN : une affectation sans tournée apparaît quand même, avec des 0)
SELECT
    a.date_jour                          AS jour,
    m.immatriculation                    AS moto,
    l.nom                                AS livreur,
    COALESCE(SUM(d.distance_km), 0)      AS kilometres_effectues,
    COALESCE(SUM(t.recette), 0)          AS montant_recette,
    COALESCE(SUM(t.carburant), 0)        AS montant_carburant
FROM affectation a
JOIN moto m         ON m.id = a.moto_id
JOIN livreur l      ON l.id = a.livreur_id
LEFT JOIN tournee t ON t.affectation_id = a.id
LEFT JOIN distance d ON d.id = t.distance_id
GROUP BY a.id, a.date_jour, m.immatriculation, l.nom
ORDER BY a.date_jour, m.immatriculation;
 
-- 2. Total du bénéfice par moto
SELECT
    m.immatriculation                                        AS moto,
    COALESCE(SUM(t.recette), 0)                              AS total_recette,
    COALESCE(SUM(t.carburant), 0)                            AS total_carburant,
    COALESCE(SUM(t.recette - t.carburant), 0)                AS benefice_total
FROM moto m
LEFT JOIN affectation a ON a.moto_id = m.id
LEFT JOIN tournee t     ON t.affectation_id = a.id
GROUP BY m.id, m.immatriculation
ORDER BY benefice_total DESC;
 
-- 3. Total du bénéfice par jour
SELECT
    a.date_jour                                  AS jour,
    SUM(t.recette)                               AS total_recette,
    SUM(t.carburant)                             AS total_carburant,
    SUM(t.recette - t.carburant)                 AS benefice_total
FROM affectation a
JOIN tournee t ON t.affectation_id = a.id
GROUP BY a.date_jour
ORDER BY a.date_jour;
 
-- 4. Tournée(s) la plus rentable de chaque jour
--    (en cas d'égalité, toutes les tournées ex aequo sont affichées)
SELECT
    a.date_jour                          AS jour,
    t.id                                 AS tournee,
    m.immatriculation                    AS moto,
    l.nom                                AS livreur,
    dep.nom                              AS depot,
    z.nom                                AS zone,
    t.date_debut,
    t.date_fin,
    t.recette,
    t.carburant,
    (t.recette - t.carburant)            AS benefice
FROM tournee t
JOIN affectation a ON a.id = t.affectation_id
JOIN moto m        ON m.id = a.moto_id
JOIN livreur l     ON l.id = a.livreur_id
JOIN distance d    ON d.id = t.distance_id
JOIN depot dep     ON dep.id = d.depot_id
JOIN zone z        ON z.id = d.zone_id
WHERE (t.recette - t.carburant) = (
    SELECT MAX(t2.recette - t2.carburant)
    FROM tournee t2
    JOIN affectation a2 ON a2.id = t2.affectation_id
    WHERE a2.date_jour = a.date_jour
)
ORDER BY a.date_jour, t.id;
 