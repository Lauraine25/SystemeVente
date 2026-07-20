<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use App\Modules\Depot\Controllers\ProductController;

AuthMiddleware::handle();

RoleMiddleware::handle([
    'Administrateur',
    'Magasinier',
    'Vendeur'
]);

$database =
    new Database();

$connection =
    $database->getConnection();

$productController =
    new ProductController(
        $connection
    );

$productController->index();