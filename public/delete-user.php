<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use App\Modules\Auth\Controllers\UserController;

AuthMiddleware::handle();

RoleMiddleware::handle([
    'Administrateur'
]);

$id = (int) (
    $_GET['id'] ?? 0
);

if ($id <= 0) {

    http_response_code(400);

    echo 'Identifiant invalide.';

    exit;
}

$userController =
    new UserController();

$userController->delete($id);