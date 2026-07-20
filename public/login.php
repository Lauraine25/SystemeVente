<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Modules\Auth\Controllers\AuthController;

$dotenv = Dotenv::createImmutable(
    dirname(__DIR__)
);

$dotenv->load();

$authController = new AuthController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $authController->login();
} else {
    $authController->showLogin();
}