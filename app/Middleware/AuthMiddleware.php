<?php

namespace App\Middleware;

class AuthMiddleware
{
    public static function handle(): void
    {
        if (
            session_status()
            === PHP_SESSION_NONE
        ) {

            session_start();
        }

        if (
            !isset(
                $_SESSION['user']
            )
        ) {

            header(
                'Location: /vente/public/login.php'
            );

            exit;
        }
    }
}
