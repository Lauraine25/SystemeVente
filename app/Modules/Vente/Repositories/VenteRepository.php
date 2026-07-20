<?php

namespace App\Modules\Vente\Repositories;

use PDO;
use PDOException;

class VenteRepository
{
    private PDO $connection;

    public function __construct(
        PDO $connection
    ) {
        $this->connection =
            $connection;
    }

    public function create(
        ?int $clientId,
        string $reference,
        float $montantTotal
    ): int {
        try {

            $sql = "
                INSERT INTO ventes (
                    reference,
                    client_id,
                    montant_total,
                    statut
                )
                VALUES (?, ?, ?, 'validee')
            ";

            $statement =
                $this->connection
                    ->prepare($sql);

            $statement->execute([
                $reference,
                $clientId,
                $montantTotal
            ]);

            return (int)
                $this->connection
                    ->lastInsertId();

        } catch (PDOException $exception) {

            if (
                $exception->errorInfo[1]
                === 1062
            ) {
                return 0;
            }

            throw $exception;
        }
    }

    public function addLine(
        int $venteId,
        int $produitId,
        int $quantite,
        float $prixUnitaire,
        float $sousTotal
    ): bool {
        $sql = "
            INSERT INTO lignes_vente (
                vente_id,
                produit_id,
                quantite,
                prix_unitaire,
                sous_total
            )
            VALUES (?, ?, ?, ?, ?)
        ";

        $statement =
            $this->connection
                ->prepare($sql);

        return $statement->execute([
            $venteId,
            $produitId,
            $quantite,
            $prixUnitaire,
            $sousTotal
        ]);
    }
    public function findAll(): array
{
    $sql = "
        SELECT
            ventes.id,
            ventes.reference,
            ventes.date_vente,
            ventes.montant_total,
            ventes.statut,
            clients.nom AS client_nom
        FROM ventes
        LEFT JOIN clients
            ON ventes.client_id = clients.id
        ORDER BY ventes.id DESC
    ";

    $statement =
        $this->connection
            ->query($sql);

    return $statement->fetchAll(
        PDO::FETCH_ASSOC
    );
}
}