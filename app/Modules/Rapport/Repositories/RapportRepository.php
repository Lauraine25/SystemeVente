<?php

namespace App\Modules\Rapport\Repositories;

use PDO;

class RapportRepository
{
    private PDO $connection;

    public function __construct(
        PDO $connection
    ) {
        $this->connection =
            $connection;
    }

    public function getTotalVentes(): float
    {
        $sql = "
            SELECT
                COALESCE(
                    SUM(montant_total),
                    0
                )
            FROM ventes
            WHERE statut = 'validee'
        ";

        return (float)
            $this->connection
                ->query($sql)
                ->fetchColumn();
    }

    public function getNombreVentes(): int
    {
        $sql = "
            SELECT
                COUNT(*)
            FROM ventes
            WHERE statut = 'validee'
        ";

        return (int)
            $this->connection
                ->query($sql)
                ->fetchColumn();
    }

    public function getTotalApprovisionnements(): float
    {
        $sql = "
            SELECT
                COALESCE(
                    SUM(montant_total),
                    0
                )
            FROM approvisionnements
            WHERE statut = 'valide'
        ";

        return (float)
            $this->connection
                ->query($sql)
                ->fetchColumn();
    }

    public function getTotalPaiements(): float
    {
        $sql = "
            SELECT
                COALESCE(
                    SUM(montant),
                    0
                )
            FROM paiements
            WHERE statut = 'paye'
        ";

        return (float)
            $this->connection
                ->query($sql)
                ->fetchColumn();
    }

    public function getProduitsStockFaible(): array
    {
        $sql = "
            SELECT
                id,
                nom,
                stock,
                stock_minimum
            FROM produits
            WHERE stock <= stock_minimum
            ORDER BY stock ASC
        ";

        $statement =
            $this->connection
                ->query($sql);

        return $statement->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    public function getVentesRecentes(): array
    {
        $sql = "
            SELECT
                id,
                reference,
                date_vente,
                montant_total,
                statut
            FROM ventes
            ORDER BY date_vente DESC
            LIMIT 5
        ";

        $statement =
            $this->connection
                ->query($sql);

        return $statement->fetchAll(
            PDO::FETCH_ASSOC
        );
    }

    public function getPaiementsRecents(): array
    {
        $sql = "
            SELECT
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
            ORDER BY
                paiements.date_paiement DESC
            LIMIT 5
        ";

        $statement =
            $this->connection
                ->query($sql);

        return $statement->fetchAll(
            PDO::FETCH_ASSOC
        );
    }
}