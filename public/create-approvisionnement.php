<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use App\Modules\Depot\Controllers\ApprovisionnementController;

AuthMiddleware::handle();

RoleMiddleware::handle([
    'Administrateur',
    'Magasinier'
]);

$database =
    new Database();

$connection =
    $database->getConnection();

$approvisionnementController =
    new ApprovisionnementController(
        $connection
    );

$approvisionnementController->create();