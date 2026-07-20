<?php

namespace App\Modules\Vente\Services;

use App\Modules\Depot\Services\ProductService;
use App\Modules\Vente\Repositories\VenteRepository;
use PDO;
use RuntimeException;
use Throwable;

class VenteService
{
    private VenteRepository
        $venteRepository;

    private ProductService
        $productService;

    private PDO $connection;

    public function __construct(
        PDO $connection,
        VenteRepository $venteRepository,
        ProductService $productService
    ) {
        $this->connection =
            $connection;

        $this->venteRepository =
            $venteRepository;

        $this->productService =
            $productService;
    }

    public function createVente(
        ?int $clientId,
        string $reference,
        int $produitId,
        int $quantite,
        float $prixUnitaire
    ): bool {
        try {

            $this->connection
                ->beginTransaction();

            $sousTotal =
                $quantite
                * $prixUnitaire;

            $venteId =
                $this->venteRepository
                    ->create(
                        $clientId,
                        $reference,
                        $sousTotal
                    );

            if (
                $venteId === 0
            ) {
                throw new RuntimeException(
                    'Cette référence de vente existe déjà.'
                );
            }

            $stockDiminue =
                $this->productService
                    ->decreaseStock(
                        $produitId,
                        $quantite
                    );

            if (
                !$stockDiminue
            ) {
                throw new RuntimeException(
                    'Stock insuffisant.'
                );
            }

            $this->venteRepository
                ->addLine(
                    $venteId,
                    $produitId,
                    $quantite,
                    $prixUnitaire,
                    $sousTotal
                );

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
    public function getAllVentes(): array
{
    return $this->venteRepository
        ->findAll();
}
}