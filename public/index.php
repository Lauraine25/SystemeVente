<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Core\Router;
use App\Modules\Auth\Controllers\AuthController;

$dotenv = Dotenv::createImmutable(
    dirname(__DIR__)
);

$dotenv->load();

$router = new Router();

$authController = new AuthController();

$router->get(
    '/login',
    [$authController, 'showLogin']
);

$router->post(
    '/login',
    [$authController, 'login']
);

$router->dispatch(
    $_SERVER['REQUEST_URI'],
    $_SERVER['REQUEST_METHOD']
);