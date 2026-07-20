<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use App\Modules\Vente\Controllers\VenteController;

AuthMiddleware::handle();

RoleMiddleware::handle([
    'Administrateur',
    'Caissier'
]);

$database =
    new Database();

$connection =
    $database->getConnection();

$venteController =
    new VenteController(
        $connection
    );

$venteController->create();