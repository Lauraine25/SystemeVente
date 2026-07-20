<?php

namespace App\Modules\Auth\Controllers;

use App\Modules\Auth\Repositories\UserRepository;
use App\Modules\Auth\Services\UserService;

class UserController
{
    private UserService $userService;

    public function __construct()
    {
        $userRepository = new UserRepository();

        $this->userService =
            new UserService(
                $userRepository
            );
    }

    public function index(): void
    {
        $users =
            $this->userService
                ->getAllUsers();

        require_once __DIR__
            . '/../Views/users.php';
    }
    public function create(): void
{
    $error = null;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $nom = trim(
            $_POST['nom'] ?? ''
        );

        $email = trim(
            $_POST['email'] ?? ''
        );

        $password =
            $_POST['password'] ?? '';

        $roleId = (int) (
            $_POST['role_id'] ?? 0
        );

        if (
            $nom === ''
            || $email === ''
            || $password === ''
            || $roleId === 0
        ) {

            $error =
                'Tous les champs sont obligatoires.';

        } else {

            $created =
                $this->userService->createUser(
                    $nom,
                    $email,
                    $password,
                    $roleId
                );
if ($created) {

    header(
        'Location: /vente/public/users.php'
    );

    exit;

} else {

    $error =
        'Cet email est déjà utilisé.';
}
        }
    }

    require_once __DIR__
        . '/../Views/create-user.php';
}
public function edit(
    int $id
): void {

    $user =
        $this->userService
            ->getUserById($id);

    if (!$user) {

        http_response_code(404);

        echo 'Utilisateur introuvable.';

        exit;
    }

    $error = null;

    if (
        $_SERVER['REQUEST_METHOD']
        === 'POST'
    ) {

        $nom = trim(
            $_POST['nom'] ?? ''
        );

        $email = trim(
            $_POST['email'] ?? ''
        );

        $password =
            $_POST['password'] ?? '';

        $roleId = (int) (
            $_POST['role_id'] ?? 0
        );

        if (
            $nom === ''
            || $email === ''
            || $roleId === 0
        ) {

            $error =
                'Les champs obligatoires sont requis.';

        } else {

            $passwordValue =
                $password !== ''
                    ? $password
                    : null;

            $updated =
                $this->userService
                    ->updateUser(
                        $id,
                        $nom,
                        $email,
                        $roleId,
                        $passwordValue
                    );

            if ($updated) {

                header(
                    'Location: /vente/public/users.php'
                );

                exit;

            } else {

                $error =
                    'Impossible de modifier l’utilisateur.';
            }
        }
    }

    require_once __DIR__
        . '/../Views/edit-user.php';
}
public function delete(
    int $id
): void {

    $user =
        $this->userService
            ->getUserById($id);

    if (!$user) {

        http_response_code(404);

        echo 'Utilisateur introuvable.';

        exit;
    }

    $this->userService
        ->deactivateUser($id);

    header(
        'Location: /vente/public/users.php'
    );

    exit;
}
}