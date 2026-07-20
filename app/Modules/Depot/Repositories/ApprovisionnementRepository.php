<?php

namespace App\Modules\Depot\Repositories;

use PDO;
use PDOException;

class ApprovisionnementRepository
{
    private PDO $connection;

    public function __construct(
        PDO $connection
    ) {
        $this->connection =
            $connection;
    }

    public function create(
        int $fournisseurId,
        string $reference,
        string $date,
        float $montantTotal
    ): int {
        try {

            $sql = "
                INSERT INTO approvisionnements (
                    fournisseur_id,
                    reference,
                    date_approvisionnement,
                    montant_total,
                    statut
                )
                VALUES (?, ?, ?, ?, 'valide')
            ";

            $statement =
                $this->connection
                    ->prepare($sql);

            $statement->execute([
                $fournisseurId,
                $reference,
                $date,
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
        int $approvisionnementId,
        int $produitId,
        int $quantite,
        float $prixUnitaire,
        float $sousTotal
    ): bool {
        $sql = "
            INSERT INTO lignes_approvisionnement (
                approvisionnement_id,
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
            $approvisionnementId,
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
                approvisionnements.id,
                approvisionnements.reference,
                approvisionnements.date_approvisionnement,
                approvisionnements.montant_total,
                approvisionnements.statut,
                fournisseurs.nom AS fournisseur_nom
            FROM approvisionnements
            INNER JOIN fournisseurs
                ON approvisionnements.fournisseur_id =
                   fournisseurs.id
            ORDER BY approvisionnements.id DESC
        ";

        $statement =
            $this->connection
                ->query($sql);

        return $statement->fetchAll(
            PDO::FETCH_ASSOC
        );
    }
}