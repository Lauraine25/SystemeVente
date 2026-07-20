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

$userController = new UserController();

$userController->create();