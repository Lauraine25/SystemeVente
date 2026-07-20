<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use App\Modules\Rapport\Controllers\RapportController;

AuthMiddleware::handle();

RoleMiddleware::handle([
    'Administrateur'
]);

$database =
    new Database();

$connection =
    $database->getConnection();

$rapportController =
    new RapportController(
        $connection
    );

$rapportController->index();