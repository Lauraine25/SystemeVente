<?php

namespace App\Middleware;

class RoleMiddleware
{
    public static function handle(
        array $rolesAutorises
    ): void {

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

        $roleUtilisateur =
            $_SESSION['user']['role_nom']
            ?? null;

        if (
            !$roleUtilisateur
            ||
            !in_array(
                $roleUtilisateur,
                $rolesAutorises,
                true
            )
        ) {

            http_response_code(
                403
            );

            echo '
                <!DOCTYPE html>
                <html lang="fr">
                <head>
                    <meta charset="UTF-8">
                    <title>
                        Accès refusé
                    </title>
                    <link
                        rel="stylesheet"
                        href="/vente/public/assets/css/app.css"
                    >
                </head>
                <body
                    class="min-h-screen
                    bg-black
                    text-orange-500
                    flex
                    items-center
                    justify-center
                    px-4"
                >
                    <div
                        class="w-full
                        max-w-md
                        rounded-2xl
                        border
                        border-red-500/40
                        bg-black
                        p-8
                        text-center"
                    >
                        <h1
                            class="mb-4
                            text-3xl
                            font-bold
                            text-red-400"
                        >
                            Accès refusé
                        </h1>

                        <p
                            class="mb-6
                            text-orange-500/70"
                        >
                            Vous n\'avez pas les permissions
                            nécessaires pour accéder à cette page.
                        </p>

                        <a
                            href="/vente/public/dashboard.php"
                            class="inline-block
                            rounded-lg
                            bg-orange-500
                            px-5
                            py-3
                            font-semibold
                            text-black
                            transition
                            duration-200
                            hover:bg-orange-400"
                        >
                            Retour au dashboard
                        </a>
                    </div>
                </body>
                </html>
            ';

            exit;
        }
    }
}
