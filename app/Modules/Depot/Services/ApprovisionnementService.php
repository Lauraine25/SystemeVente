<?php

namespace App\Modules\Depot\Services;

use App\Modules\Depot\Repositories\ApprovisionnementRepository;
use PDO;
use RuntimeException;
use Throwable;

class ApprovisionnementService
{
    private ApprovisionnementRepository
        $approvisionnementRepository;

    private ProductService
        $productService;

    private PDO $connection;

    public function __construct(
        PDO $connection,
        ApprovisionnementRepository
            $approvisionnementRepository,
        ProductService $productService
    ) {
        $this->connection =
            $connection;

        $this->approvisionnementRepository =
            $approvisionnementRepository;

        $this->productService =
            $productService;
    }

    public function createApprovisionnement(
        int $fournisseurId,
        string $reference,
        string $date,
        array $lignes
    ): bool {
        try {

            $this->connection
                ->beginTransaction();

            $montantTotal = 0;

            foreach ($lignes as $ligne) {

                $montantTotal +=
                    $ligne['quantite']
                    * $ligne['prix_unitaire'];
            }

            $approvisionnementId =
                $this->approvisionnementRepository
                    ->create(
                        $fournisseurId,
                        $reference,
                        $date,
                        $montantTotal
                    );

            if (
                $approvisionnementId === 0
            ) {
                throw new RuntimeException(
                    'Cette référence existe déjà.'
                );
            }

            foreach ($lignes as $ligne) {

                $sousTotal =
                    $ligne['quantite']
                    * $ligne['prix_unitaire'];

                $this->approvisionnementRepository
                    ->addLine(
                        $approvisionnementId,
                        $ligne['produit_id'],
                        $ligne['quantite'],
                        $ligne['prix_unitaire'],
                        $sousTotal
                    );

                $this->productService
                    ->increaseStock(
                        $ligne['produit_id'],
                        $ligne['quantite']
                    );
            }

            $this->connection
                ->commit();

            return true;

        } catch (Throwable $exception) {

            if (
                $this->connection
                    ->inTransaction()
            ) {
                $this->connection
                    ->rollBack();
            }

            throw $exception;
        }
    }
    public function getAllApprovisionnements(): array
{
    return $this->approvisionnementRepository
        ->findAll();
}
}