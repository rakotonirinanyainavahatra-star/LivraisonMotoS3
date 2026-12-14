CREATE DATABASE IF NOT EXISTS livraison CHARACTER SET utf8mb4;
USE livraison;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS tournee;
DROP TABLE IF EXISTS affectation;
DROP TABLE IF EXISTS trajet;
DROP TABLE IF EXISTS panne;
DROP TABLE IF EXISTS salaire;
DROP TABLE IF EXISTS moto;
DROP TABLE IF EXISTS livreur;
DROP TABLE IF EXISTS depot;
DROP TABLE IF EXISTS zone;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE livreur (
    id    INT PRIMARY KEY AUTO_INCREMENT,
    nom   VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE moto (
    id                  INT PRIMARY KEY AUTO_INCREMENT,
    immatriculation     VARCHAR(20) NOT NULL UNIQUE,
    versement_minimum   DOUBLE NOT NULL
) ENGINE=InnoDB;

CREATE TABLE depot (
    id    INT PRIMARY KEY AUTO_INCREMENT,
    nom   VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE zone (
    id    INT PRIMARY KEY AUTO_INCREMENT,
    nom   VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE trajet (
    id           INT PRIMARY KEY AUTO_INCREMENT,
    depot_id     INT NOT NULL,
    zone_id      INT NOT NULL,
    distance_km  DOUBLE NOT NULL,
    UNIQUE (depot_id, zone_id),
    FOREIGN KEY (depot_id) REFERENCES depot(id),
    FOREIGN KEY (zone_id) REFERENCES zone(id)
) ENGINE=InnoDB;

CREATE TABLE affectation (
    id          INT PRIMARY KEY AUTO_INCREMENT,
    date_jour   DATE NOT NULL,
    moto_id     INT NOT NULL,
    livreur_id  INT NOT NULL,
    UNIQUE (date_jour, moto_id),
    UNIQUE (date_jour, livreur_id),
    FOREIGN KEY (moto_id) REFERENCES moto(id),
    FOREIGN KEY (livreur_id) REFERENCES livreur(id)
) ENGINE=InnoDB;

CREATE TABLE tournee (
    id              INT PRIMARY KEY AUTO_INCREMENT,
    affectation_id  INT NOT NULL,
    trajet_id       INT NOT NULL,
    date_debut      DATETIME NOT NULL,
    date_fin        DATETIME NOT NULL,
    recette         DOUBLE NOT NULL,
    carburant       DOUBLE NOT NULL,
    CHECK (date_fin >= date_debut),
    FOREIGN KEY (affectation_id) REFERENCES affectation(id),
    FOREIGN KEY (trajet_id) REFERENCES trajet(id)
) ENGINE=InnoDB;

CREATE TABLE panne (
    id          INT PRIMARY KEY AUTO_INCREMENT,
    moto_id     INT NOT NULL,
    date_debut  DATETIME NOT NULL,
    date_fin    DATETIME NOT NULL,
    CHECK (date_fin >= date_debut),
    FOREIGN KEY (moto_id) REFERENCES moto(id)
) ENGINE=InnoDB;

CREATE TABLE salaire (
    id              INT PRIMARY KEY AUTO_INCREMENT,
    date_effet      DATE NOT NULL UNIQUE,
    taux_normal     DOUBLE NOT NULL,
    taux_reduit     DOUBLE NOT NULL
) ENGINE=InnoDB;

INSERT INTO livreur (nom) VALUES
('Rakoto Andry'), ('Rabe Mialy'), ('Randria Tiana'), ('Razafy Hery');

INSERT INTO moto (immatriculation, versement_minimum) VALUES
('1234 TAA', 40000),
('5678 TBB', 45000),
('9012 TCC', 35000);

INSERT INTO depot (nom) VALUES
('Dépôt Ankorondrano'), ('Dépôt Analakely');

INSERT INTO zone (nom) VALUES
('Analakely'), ('Ivandry'), ('Ambohijatovo'), ('Itaosy'), ('Ankadifotsy');

INSERT INTO trajet (depot_id, zone_id, distance_km) VALUES
(1, 1, 6.5),   -- Ankorondrano -> Analakely
(1, 2, 4.0),   -- Ankorondrano -> Ivandry
(1, 3, 8.0),   -- Ankorondrano -> Ambohijatovo
(1, 4, 14.0),  -- Ankorondrano -> Itaosy
(2, 1, 1.5),   -- Analakely -> Analakely
(2, 2, 7.0),   -- Analakely -> Ivandry
(2, 4, 12.0),  -- Analakely -> Itaosy
(2, 5, 3.5);   -- Analakely -> Ankadifotsy

INSERT INTO salaire (date_effet, taux_normal, taux_reduit) VALUES
('2026-01-01', 0.25, 0.08);