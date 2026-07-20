<?php

namespace App\Modules\Depot\Controllers;

use App\Modules\Depot\Repositories\ApprovisionnementRepository;
use App\Modules\Depot\Repositories\FournisseurRepository;
use App\Modules\Depot\Repositories\ProductRepository;
use App\Modules\Depot\Services\ApprovisionnementService;
use App\Modules\Depot\Services\FournisseurService;
use App\Modules\Depot\Services\ProductService;
use PDO;
use RuntimeException;

class ApprovisionnementController
{
    private ApprovisionnementService
        $approvisionnementService;

    private ProductService
        $productService;

    private FournisseurService
        $fournisseurService;

    public function __construct(
        PDO $connection
    ) {
        $approvisionnementRepository =
            new ApprovisionnementRepository(
                $connection
            );

        $productRepository =
            new ProductRepository(
                $connection
            );

        $fournisseurRepository =
            new FournisseurRepository(
                $connection
            );

        $this->productService =
            new ProductService(
                $productRepository
            );

        $this->fournisseurService =
            new FournisseurService(
                $fournisseurRepository
            );

        $this->approvisionnementService =
            new ApprovisionnementService(
                $connection,
                $approvisionnementRepository,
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
            $fournisseurId =
                (int) (
                    $_POST['fournisseur_id']
                    ?? 0
                );

            $reference = trim(
                $_POST['reference']
                ?? ''
            );

            $date =
                $_POST[
                    'date_approvisionnement'
                ]
                ?? '';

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
                $fournisseurId <= 0
                || $reference === ''
                || $date === ''
                || $produitId <= 0
                || $quantite <= 0
                || $prixUnitaire <= 0
            ) {
                $error =
                    'Tous les champs sont obligatoires.';
            } else {

                try {

                    $created =
                        $this->approvisionnementService
                            ->createApprovisionnement(
                                $fournisseurId,
                                $reference,
                                $date,
                                [
                                    [
                                        'produit_id'
                                            => $produitId,

                                        'quantite'
                                            => $quantite,

                                        'prix_unitaire'
                                            => $prixUnitaire
                                    ]
                                ]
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

        $fournisseurs =
            $this->fournisseurService
                ->getAllFournisseurs();

        require_once __DIR__
            . '/../Views/create-approvisionnement.php';
    }
    public function index(): void
{
    $approvisionnements =
        $this->approvisionnementService
            ->getAllApprovisionnements();

    require_once __DIR__
        . '/../Views/approvisionnements.php';
}
}