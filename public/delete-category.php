<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Config\Database;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use App\Modules\Depot\Controllers\CategoryController;

AuthMiddleware::handle();

RoleMiddleware::handle([
    'Administrateur',
    'Magasinier'
]);

$id = (int) (
    $_GET['id'] ?? 0
);

if ($id <= 0) {

    http_response_code(400);

    echo 'Identifiant invalide.';

    exit;
}

$database =
    new Database();

$connection =
    $database->getConnection();

$categoryController =
    new CategoryController(
        $connection
    );

$categoryController->delete($id);