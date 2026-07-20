<?php

namespace App\Modules\Auth\Controllers;

use App\Modules\Auth\Repositories\UserRepository;
use App\Modules\Auth\Services\AuthService;

class AuthController
{
    private AuthService $authService;

    public function __construct()
    {
        $userRepository =
            new UserRepository();

        $this->authService =
            new AuthService(
                $userRepository
            );
    }

    public function showLogin(): void
    {
        require_once
            __DIR__
            . '/../Views/login.php';
    }

    public function login(): void
    {
        $email =
            trim(
                $_POST['email']
                ?? ''
            );

        $password =
            $_POST['password']
            ?? '';

        if (
            empty($email)
            ||
            empty($password)
        ) {

            $_SESSION['error'] =
                'Veuillez remplir tous les champs.';

            header(
                'Location: /vente/public/login.php'
            );

            exit;
        }

        if (
            !filter_var(
                $email,
                FILTER_VALIDATE_EMAIL
            )
        ) {

            $_SESSION['error'] =
                'Veuillez saisir une adresse email valide.';

            header(
                'Location: /vente/public/login.php'
            );

            exit;
        }

        $user =
            $this->authService->login(
                $email,
                $password
            );

        if (
            !$user
        ) {

            $_SESSION['error'] =
                'Email ou mot de passe incorrect.';

            header(
                'Location: /vente/public/login.php'
            );

            exit;
        }

        session_regenerate_id(
            true
        );

        $_SESSION['user'] =
            $user;

        header(
            'Location: /vente/public/dashboard.php'
        );

        exit;
    }
}
