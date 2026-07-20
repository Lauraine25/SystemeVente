<?php

namespace App\Modules\Auth\Repositories;

use App\Config\Database;
use PDO;

class UserRepository
{
    private PDO $connection;

    public function __construct()
    {
        $database =
            new Database();

        $this->connection =
            $database->getConnection();
    }

    public function findByEmail(
        string $email
    ): ?array {

        $sql = "
            SELECT
                users.*,
                roles.nom AS role_nom
            FROM users
            INNER JOIN roles
                ON users.role_id = roles.id
            WHERE users.email = ?
            AND users.actif = 1
            LIMIT 1
        ";

        $statement =
            $this->connection
            ->prepare(
                $sql
            );

        $statement->execute([
            $email
        ]);

        $user =
            $statement
            ->fetch(
                PDO::FETCH_ASSOC
            );

        return $user ?: null;
    }

    public function findAll(): array
    {
        $sql = "
            SELECT
                users.id,
                users.nom,
                users.email,
                users.actif,
                users.created_at,
                roles.nom AS role_nom
            FROM users
            INNER JOIN roles
                ON users.role_id = roles.id
            ORDER BY users.id DESC
        ";

        $statement =
            $this->connection
            ->prepare(
                $sql
            );

        $statement->execute();

        return $statement
            ->fetchAll(
                PDO::FETCH_ASSOC
            );
    }

    public function create(
        string $nom,
        string $email,
        string $password,
        int $roleId,
        int $actif = 1
    ): bool {

        $sql = "
            INSERT INTO users (
                nom,
                email,
                password,
                role_id,
                actif
            )
            VALUES (?, ?, ?, ?, ?)
        ";

        $statement =
            $this->connection
            ->prepare(
                $sql
            );

        return $statement->execute([
            $nom,
            $email,
            $password,
            $roleId,
            $actif
        ]);
    }

    public function existsByEmail(
        string $email
    ): bool {

        $sql = "
            SELECT id
            FROM users
            WHERE email = ?
            LIMIT 1
        ";

        $statement =
            $this->connection
            ->prepare(
                $sql
            );

        $statement->execute([
            $email
        ]);

        return
            $statement->fetch()
            !== false;
    }

    public function findById(
        int $id
    ): ?array {

        $sql = "
            SELECT
                users.id,
                users.nom,
                users.email,
                users.role_id,
                users.actif,
                roles.nom AS role_nom
            FROM users
            INNER JOIN roles
                ON users.role_id = roles.id
            WHERE users.id = ?
            LIMIT 1
        ";

        $statement =
            $this->connection
            ->prepare(
                $sql
            );

        $statement->execute([
            $id
        ]);

        $user =
            $statement
            ->fetch(
                PDO::FETCH_ASSOC
            );

        return $user ?: null;
    }

    public function update(
        int $id,
        string $nom,
        string $email,
        int $roleId,
        ?string $password = null
    ): bool {

        if (
            $password !== null
        ) {

            $sql = "
                UPDATE users
                SET
                    nom = ?,
                    email = ?,
                    password = ?,
                    role_id = ?
                WHERE id = ?
            ";

            $statement =
                $this->connection
                ->prepare(
                    $sql
                );

            return $statement->execute([
                $nom,
                $email,
                $password,
                $roleId,
                $id
            ]);
        }

        $sql = "
            UPDATE users
            SET
                nom = ?,
                email = ?,
                role_id = ?
            WHERE id = ?
        ";

        $statement =
            $this->connection
            ->prepare(
                $sql
            );

        return $statement->execute([
            $nom,
            $email,
            $roleId,
            $id
        ]);
    }

    public function delete(
        int $id
    ): bool {

        $sql = "
            DELETE FROM users
            WHERE id = ?
        ";

        $statement =
            $this->connection
            ->prepare(
                $sql
            );

        return $statement->execute([
            $id
        ]);
    }

    public function deactivate(
        int $id
    ): bool {

        $sql = "
            UPDATE users
            SET actif = 0
            WHERE id = ?
        ";

        $statement =
            $this->connection
            ->prepare(
                $sql
            );

        return $statement->execute([
            $id
        ]);
    }
}
