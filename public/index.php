<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require __DIR__ . '/../vendor/autoload.php';

session_start();

Flight::register('db', PDO::class, ['sqlite:' . __DIR__ . '/../database/app.sqlite'], function (PDO $pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

Flight::set('flight.views.path', __DIR__ . '/../app/views');

require __DIR__ . '/../app/config/routes.php';

Flight::set('flight.handle_errors', false);
Flight::start();