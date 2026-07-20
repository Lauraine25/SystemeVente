<?php

namespace App\Modules\Depot\Repositories;

use PDO;

class FournisseurRepository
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
                nom,
                telephone,
                email
            FROM fournisseurs
            ORDER BY nom ASC
        ";

        $statement =
            $this->connection
                ->query($sql);

        return $statement->fetchAll(
            PDO::FETCH_ASSOC
        );
    }
}