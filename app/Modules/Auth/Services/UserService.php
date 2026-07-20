<?php

namespace App\Modules\Auth\Services;

use App\Modules\Auth\Repositories\UserRepository;

class UserService
{
    private UserRepository $userRepository;

    public function __construct(
        UserRepository $userRepository
    ) {
        $this->userRepository =
            $userRepository;
    }

    public function getAllUsers(): array
    {
        return $this->userRepository
            ->findAll();
    }

    public function createUser(
        string $nom,
        string $email,
        string $password,
        int $roleId
    ): bool {
        $emailExists =
            $this->userRepository
                ->existsByEmail($email);

        if ($emailExists) {
            return false;
        }

        $hashedPassword =
            password_hash(
                $password,
                PASSWORD_DEFAULT
            );

        return $this->userRepository->create(
            $nom,
            $email,
            $hashedPassword,
            $roleId
        );
    }

    public function getUserById(
        int $id
    ): ?array {
        return $this->userRepository
            ->findById($id);
    }

    public function updateUser(
        int $id,
        string $nom,
        string $email,
        int $roleId,
        ?string $password = null
    ): bool {

        $hashedPassword = null;

        if (
            $password !== null
            && $password !== ''
        ) {

            $hashedPassword =
                password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );
        }

        return $this->userRepository->update(
            $id,
            $nom,
            $email,
            $roleId,
            $hashedPassword
        );
    }

    public function deleteUser(
        int $id
    ): bool {
        return $this->userRepository
            ->delete($id);
    }

    public function deactivateUser(
        int $id
    ): bool {
        return $this->userRepository
            ->deactivate($id);
    }
}