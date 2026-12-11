<?php
// Crée la base SQLite et quelques données : php database/init.php
$pdo = new PDO('sqlite:' . __DIR__ . '/app.sqlite');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$pdo->exec('DROP TABLE IF EXISTS moto');
$pdo->exec('DROP TABLE IF EXISTS livreur');
$pdo->exec('DROP TABLE IF EXISTS zone');
$pdo->exec('DROP TABLE IF EXISTS tourner');
$pdo->exec('DROP TABLE IF EXISTS panne');
$pdo->exec('DROP TABLE IF EXISTS salaire');

// $pdo->exec('CREATE TABLE etudiant (
//     id INTEGER PRIMARY KEY AUTOINCREMENT,
//     nom TEXT NOT NULL,
//     prenom TEXT NOT NULL,
//     email TEXT NOT NULL,
//     promo TEXT NOT NULL
// )');

$pdo->exec('CREATE TABLE livreur (
            id    INTEGER PRIMARY KEY AUTOINCREMENT,
            nom   TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE moto (
            id                  INTEGER PRIMARY KEY AUTOINCREMENT,
            immatriculation     TEXT NOT NULL UNIQUE,
            versement_minimum   REAL NOT NULL
)');

$pdo->exec('CREATE TABLE depot (
            id    INTEGER PRIMARY KEY AUTOINCREMENT,
            nom   TEXT NOT NULL
)');

$pdo->exec('CREATE TABLE zone (
            id    INTEGER PRIMARY KEY AUTOINCREMENT,
            nom   TEXT NOT NULL                        -- Analakely, Ivandry...
)');

$pdo->exec('CREATE TABLE trajet (
            id           INTEGER PRIMARY KEY AUTOINCREMENT,
            depot_id     INTEGER NOT NULL REFERENCES depot(id),
            zone_id      INTEGER NOT NULL REFERENCES zone(id),
            distance_km  REAL NOT NULL,
            UNIQUE (depot_id, zone_id)
)');

$pdo->exec('CREATE TABLE affectation (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    date_jour   TEXT NOT NULL,
    moto_id     INTEGER NOT NULL REFERENCES moto(id),
    livreur_id  INTEGER NOT NULL REFERENCES livreur(id),
    UNIQUE (date_jour, moto_id), 
    UNIQUE (date_jour, livreur_id)
)');

$pdo->exec('CREATE TABLE tournee (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    affectation_id  INTEGER NOT NULL REFERENCES affectation(id),
    trajet_id       INTEGER NOT NULL REFERENCES trajet(id),
    date_debut      TEXT NOT NULL,
    date_fin        TEXT NOT NULL,
    recette         REAL NOT NULL,
    carburant       REAL NOT NULL,
    CHECK (date_fin >= date_debut)
)');

$pdo->exec('CREATE TABLE panne (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    moto_id     INTEGER NOT NULL REFERENCES moto(id),
    date_debut  TEXT NOT NULL,
    date_fin    TEXT NOT NULL,
    CHECK (date_fin >= date_debut)
)');

$pdo->exec('CREATE TABLE salaire (
    id              INTEGER PRIMARY KEY AUTOINCREMENT,
    date_effet      TEXT NOT NULL UNIQUE, 
    taux_normal     REAL NOT NULL,
    taux_reduit     REAL NOT NULL
)');

// $st = $pdo->prepare('INSERT INTO etudiant (nom, prenom, email, promo) VALUES (?,?,?,?)');
// foreach ([
//     ['Rakoto', 'Andry', 'andry@example.mg', 'Promo 6'],
//     ['Rabe', 'Mialy', 'mialy@example.mg', 'Promo 6'],
//     ['Randria', 'Tiana', 'tiana@example.mg', 'Promo 5'],
//     ['Razafy', 'Hery', 'hery@example.mg', 'Promo 6'],
// ] as $row) { $st->execute($row); }

$st = $pdo->prepare('INSERT INTO livreur (nom) VALUES (?)');
foreach (['Rakoto Andry', 'Rabe Mialy', 'Randria Tiana', 'Razafy Hery'] as $nom) {
    $st->execute([$nom]);
}

$st = $pdo->prepare('INSERT INTO moto (immatriculation, versement_minimum) VALUES (?,?)');
foreach ([
    ['1234 TAA', 40000],
    ['5678 TBB', 45000],
    ['9012 TCC', 35000],
] as $row) { $st->execute($row); 
}

$st = $pdo->prepare('INSERT INTO depot (nom) VALUES (?)');
foreach (['Dépôt Ankorondrano', 'Dépôt Analakely'] as $nom) {
    $st->execute([$nom]);
}

$st = $pdo->prepare('INSERT INTO zone (nom) VALUES (?)');
foreach (['Analakely', 'Ivandry', 'Ambohijatovo', 'Itaosy', 'Ankadifotsy'] as $nom) {
    $st->execute([$nom]);
}

$st = $pdo->prepare('INSERT INTO trajet (depot_id, zone_id, distance_km) VALUES (?,?,?)');
foreach ([
    [1, 1, 6.5],   // Ankorondrano -> Analakely
    [1, 2, 4.0],   // Ankorondrano -> Ivandry
    [1, 3, 8.0],   // Ankorondrano -> Ambohijatovo
    [1, 4, 14.0],  // Ankorondrano -> Itaosy
    [2, 1, 1.5],   // Analakely -> Analakely
    [2, 2, 7.0],   // Analakely -> Ivandry
    [2, 4, 12.0],  // Analakely -> Itaosy
    [2, 5, 3.5],   // Analakely -> Ankadifotsy
] as $row) { $st->execute($row); }

$st = $pdo->prepare('INSERT INTO salaire (date_effet, taux_normal, taux_reduit) VALUES (?,?,?)');
$st->execute(['2026-01-01', 0.25, 0.08]);

echo "Base créée : database/app.sqlite\n";
