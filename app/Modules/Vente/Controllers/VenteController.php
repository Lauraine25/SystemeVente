<?php

namespace App\Modules\Vente\Controllers;

use App\Modules\Depot\Repositories\ProductRepository;
use App\Modules\Depot\Services\ProductService;
use App\Modules\Vente\Repositories\VenteRepository;
use App\Modules\Vente\Services\VenteService;
use PDO;
use RuntimeException;

class VenteController
{
    private VenteService
        $venteService;

    private ProductService
        $productService;

    public function __construct(
        PDO $connection
    ) {
        $productRepository =
            new ProductRepository(
                $connection
            );

        $venteRepository =
            new VenteRepository(
                $connection
            );

        $this->productService =
            new ProductService(
                $productRepository
            );

        $this->venteService =
            new VenteService(
                $connection,
                $venteRepository,
                $this->productService
            );
    }

    public function create(): void
    {
        $error = null;

        if (
            $_SERVER['REQUEST_METHOD']
            === 'POST'
        ) {
            $clientId =
                !empty(
                    $_POST['client_id']
                )
                ? (int)
                    $_POST['client_id']
                : null;

            $reference = trim(
                $_POST['reference']
                ?? ''
            );

            $produitId =
                (int) (
                    $_POST['produit_id']
                    ?? 0
                );

            $quantite =
                (int) (
                    $_POST['quantite']
                    ?? 0
                );

            $prixUnitaire =
                (float) (
                    $_POST['prix_unitaire']
                    ?? 0
                );

            if (
                $reference === ''
                || $produitId <= 0
                || $quantite <= 0
                || $prixUnitaire <= 0
            ) {
                $error =
                    'Tous les champs sont obligatoires.';

            } else {

                try {

                    $created =
                        $this->venteService
                            ->createVente(
                                $clientId,
                                $reference,
                                $produitId,
                                $quantite,
                                $prixUnitaire
                            );

                    if ($created) {

                        header(
                            'Location: /vente/public/products.php'
                        );

                        exit;
                    }

                } catch (
                    RuntimeException $exception
                ) {

                    $error =
                        $exception->getMessage();
                }
            }
        }

        $products =
            $this->productService
                ->getAllProducts();

        require_once __DIR__
            . '/../Views/create-vente.php';
    }
    public function index(): void
{
    $ventes =
        $this->venteService
            ->getAllVentes();

    require_once __DIR__
        . '/../Views/ventes.php';
}
}