<?php

namespace App\Modules\Auth\Services;

use App\Modules\Auth\Repositories\UserRepository;

class AuthService
{
    private UserRepository $userRepository;

    public function __construct(
        UserRepository $userRepository
    ) {
        $this->userRepository =
            $userRepository;
    }

    public function login(
        string $email,
        string $password
    ): ?array {

        $user =
            $this->userRepository
            ->findByEmail(
                $email
            );

        if (
            !$user
        ) {

            return null;
        }

        if (
            !password_verify(
                $password,
                $user['password']
            )
        ) {

            return null;
        }

        if (
            isset(
                $user['statut']
            )
            &&
            $user['statut']
            !==
            'Actif'
        ) {

            return null;
        }

        return $user;
    }
}
