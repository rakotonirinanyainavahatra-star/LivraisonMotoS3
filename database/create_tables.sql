-- create_tables.sql : structure de la base "livraison" (MySQL)

CREATE DATABASE IF NOT EXISTS livraison CHARACTER SET utf8mb4;
USE livraison;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS tournee;
DROP TABLE IF EXISTS affectation;
DROP TABLE IF EXISTS distance;
DROP TABLE IF EXISTS panne;
DROP TABLE IF EXISTS salaire;
DROP TABLE IF EXISTS moto;
DROP TABLE IF EXISTS livreur;
DROP TABLE IF EXISTS depot;
DROP TABLE IF EXISTS zone;
SET FOREIGN_KEY_CHECKS = 1;

-- Tables de référence
CREATE TABLE livreur (
    id    INT PRIMARY KEY AUTO_INCREMENT,
    nom   VARCHAR(100) NOT NULL
);

CREATE TABLE moto (
    id                  INT PRIMARY KEY AUTO_INCREMENT,
    immatriculation     VARCHAR(20) NOT NULL UNIQUE,
    versement_minimum   DOUBLE NOT NULL
);

CREATE TABLE depot (
    id    INT PRIMARY KEY AUTO_INCREMENT,
    nom   VARCHAR(100) NOT NULL
);

CREATE TABLE zone (
    id    INT PRIMARY KEY AUTO_INCREMENT,
    nom   VARCHAR(100) NOT NULL
);

-- Distance en km pour chaque couple (dépôt de départ, zone de livraison)
CREATE TABLE distance (
    id           INT PRIMARY KEY AUTO_INCREMENT,
    depot_id     INT NOT NULL,
    zone_id      INT NOT NULL,
    distance_km  DOUBLE NOT NULL,
    UNIQUE (depot_id, zone_id),
    FOREIGN KEY (depot_id) REFERENCES depot(id),
    FOREIGN KEY (zone_id) REFERENCES zone(id)
);

-- Un livreur a une seule moto par jour, et une moto a un seul livreur par jour
CREATE TABLE affectation (
    id          INT PRIMARY KEY AUTO_INCREMENT,
    date_jour   DATE NOT NULL,
    moto_id     INT NOT NULL,
    livreur_id  INT NOT NULL,
    UNIQUE (date_jour, moto_id),
    UNIQUE (date_jour, livreur_id),
    FOREIGN KEY (moto_id) REFERENCES moto(id),
    FOREIGN KEY (livreur_id) REFERENCES livreur(id)
);

-- Une tournée : début, fin, recette, carburant, rattachée à une affectation et une distance
CREATE TABLE tournee (
    id              INT PRIMARY KEY AUTO_INCREMENT,
    affectation_id  INT NOT NULL,
    distance_id     INT NOT NULL,
    date_debut      DATETIME NOT NULL,
    date_fin        DATETIME NOT NULL,
    recette         DOUBLE NOT NULL,
    carburant       DOUBLE NOT NULL,
    CHECK (date_fin >= date_debut),
    FOREIGN KEY (affectation_id) REFERENCES affectation(id),
    FOREIGN KEY (distance_id) REFERENCES distance(id)
);

CREATE TABLE panne (
    id          INT PRIMARY KEY AUTO_INCREMENT,
    moto_id     INT NOT NULL,
    date_debut  DATETIME NOT NULL,
    date_fin    DATETIME NOT NULL,
    CHECK (date_fin >= date_debut),
    FOREIGN KEY (moto_id) REFERENCES moto(id)
);

-- Pourcentages historisés : le taux applicable est la dernière ligne dont date_effet <= date de la tournée
CREATE TABLE salaire (
    id              INT PRIMARY KEY AUTO_INCREMENT,
    date_effet      DATE NOT NULL UNIQUE,
    taux_normal     DOUBLE NOT NULL,
    taux_reduit     DOUBLE NOT NULL
);