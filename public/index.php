<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../app/config/config.php';
Flight::set('db_dsn', $config['db_dsn']);
Flight::set('flight.views.path', $config['views_path']);

require __DIR__ . '/../app/config/routes.php';

Flight::start();
