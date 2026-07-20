<?php

namespace App\Modules\Depot\Repositories;

use PDO;
use PDOException;
class CategoryRepository
{
    private PDO $connection;

    public function __construct(
        PDO $connection
    ) {
        $this->connection =
            $connection;
    }

    public function findAll(): array
    {
        $sql = "
            SELECT
                id,
                nom
            FROM categories
            ORDER BY nom ASC
        ";

        $statement =
            $this->connection
                ->query($sql);

        return $statement->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    public function findById(
        int $id
    ): ?array {
        $sql = "
            SELECT
                id,
                nom,
                description
            FROM categories
            WHERE id = ?
            LIMIT 1
        ";

        $statement =
            $this->connection->prepare($sql);

        $statement->execute([
            $id
        ]);

        $category =
            $statement->fetch(
                PDO::FETCH_ASSOC
            );

        return $category ?: null;
    }

    public function create(
    string $nom,
    ?string $description
): bool {
    try {

        $sql = "
            INSERT INTO categories (
                nom,
                description
            )
            VALUES (?, ?)
        ";

        $statement =
            $this->connection
                ->prepare($sql);

        return $statement->execute([
            $nom,
            $description
        ]);

    } catch (PDOException $exception) {

        if (
            $exception->errorInfo[1]
            === 1062
        ) {
            return false;
        }

        throw $exception;
    }
}
public function update(
    int $id,
    string $nom,
    ?string $description
): bool {
    try {

        $sql = "
            UPDATE categories
            SET
                nom = ?,
                description = ?
            WHERE id = ?
        ";

        $statement =
            $this->connection
                ->prepare($sql);

        return $statement->execute([
            $nom,
            $description,
            $id
        ]);

    } catch (PDOException $exception) {

        if (
            $exception->errorInfo[1]
            === 1062
        ) {
            return false;
        }

        throw $exception;
    }
}
public function delete(
    int $id
): bool {
    try {

        $sql = "
            DELETE FROM categories
            WHERE id = ?
        ";

        $statement =
            $this->connection
                ->prepare($sql);

        return $statement->execute([
            $id
        ]);

    } catch (PDOException $exception) {

        if (
            $exception->errorInfo[1]
            === 1451
        ) {
            return false;
        }

        throw $exception;
    }
}
}