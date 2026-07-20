<?php

namespace App\Modules\Caisse\Repositories;

use PDO;

class PaiementRepository
{
    private PDO $connection;

    public function __construct(
        PDO $connection
    ) {
        $this->connection =
            $connection;
    }

    public function create(
        int $venteId,
        float $montant,
        string $modePaiement
    ): int {
        $sql = "
            INSERT INTO paiements (
                vente_id,
                montant,
                mode_paiement,
                statut
            )
            VALUES (?, ?, ?, 'paye')
        ";

        $statement =
            $this->connection
                ->prepare($sql);

        $statement->execute([
            $venteId,
            $montant,
            $modePaiement
        ]);

        return (int)
            $this->connection
                ->lastInsertId();
    }

    public function findAll(): array
    {
        $sql = "
            SELECT
                paiements.id,
                paiements.vente_id,
                paiements.montant,
                paiements.mode_paiement,
                paiements.date_paiement,
                paiements.statut,
                ventes.reference
                    AS vente_reference
            FROM paiements
            INNER JOIN ventes
                ON paiements.vente_id =
                   ventes.id
            ORDER BY paiements.id DESC
        ";

        $statement =
            $this->connection
                ->query($sql);

        return $statement->fetchAll(
            PDO::FETCH_ASSOC
        );
    }
}