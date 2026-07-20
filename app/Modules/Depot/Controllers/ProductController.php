<?php

namespace App\Modules\Depot\Controllers;

use App\Modules\Depot\Repositories\ProductRepository;
use App\Modules\Depot\Services\ProductService;
use App\Modules\Depot\Repositories\CategoryRepository;
use App\Modules\Depot\Services\CategoryService;
use PDO;

class ProductController
{
    private ProductService $productService;
    private CategoryService $categoryService;

   public function __construct(
    PDO $connection
) {
    $productRepository =
        new ProductRepository(
            $connection
        );

    $this->productService =
        new ProductService(
            $productRepository
        );

    $categoryRepository =
        new CategoryRepository(
            $connection
        );

    $this->categoryService =
        new CategoryService(
            $categoryRepository
        );
}

   public function index(): void
{
    $products =
        $this->productService
            ->getAllProducts();

    $categories =
        $this->categoryService
            ->getAllCategories();

    require_once __DIR__
        . '/../Views/products.php';
}
public function create(): void
{
    $categories =
        $this->categoryService
            ->getAllCategories();

    $error = null;

    if (
        $_SERVER['REQUEST_METHOD']
        === 'POST'
    ) {

        $nom = trim(
            $_POST['nom'] ?? ''
        );

        $reference = trim(
            $_POST['reference'] ?? ''
        );

        $description = trim(
            $_POST['description'] ?? ''
        );

        $prixAchat = (float) (
            $_POST['prix_achat'] ?? 0
        );

        $prixVente = (float) (
            $_POST['prix_vente'] ?? 0
        );

        $stock = (int) (
            $_POST['stock'] ?? 0
        );

        $stockMinimum = (int) (
            $_POST['stock_minimum'] ?? 5
        );

        $categorieId = (int) (
            $_POST['categorie_id'] ?? 0
        );

        if (
            $nom === ''
            || $reference === ''
            || $categorieId === 0
        ) {

            $error =
                'Les champs obligatoires sont requis.';

        } else {

            $created =
                $this->productService
                    ->createProduct(
                        $nom,
                        $reference,
                        $description !== ''
                            ? $description
                            : null,
                        $prixAchat,
                        $prixVente,
                        $stock,
                        $stockMinimum,
                        $categorieId
                    );

            if ($created) {

                header(
                    'Location: /vente/public/products.php'
                );

                exit;

            } else {

                $error =
                    'Impossible de créer le produit.';
            }
        }
    }

    require_once __DIR__
        . '/../Views/create-product.php';
}
public function edit(
    int $id
): void {

    $product =
        $this->productService
            ->getProductById($id);

    if (!$product) {

        http_response_code(404);

        echo 'Produit introuvable.';

        exit;
    }

    $categories =
        $this->categoryService
            ->getAllCategories();

    $error = null;

    if (
        $_SERVER['REQUEST_METHOD']
        === 'POST'
    ) {

        $nom = trim(
            $_POST['nom'] ?? ''
        );

        $reference = trim(
            $_POST['reference'] ?? ''
        );

        $description = trim(
            $_POST['description'] ?? ''
        );

        $prixAchat = (float) (
            $_POST['prix_achat'] ?? 0
        );

        $prixVente = (float) (
            $_POST['prix_vente'] ?? 0
        );

        $stockMinimum = (int) (
            $_POST['stock_minimum'] ?? 5
        );

        $categorieId = (int) (
            $_POST['categorie_id'] ?? 0
        );

        if (
            $nom === ''
            || $reference === ''
            || $categorieId === 0
        ) {

            $error =
                'Les champs obligatoires sont requis.';

        } else {

            $updated =
                $this->productService
                    ->updateProduct(
                        $id,
                        $nom,
                        $reference,
                        $description !== ''
                            ? $description
                            : null,
                        $prixAchat,
                        $prixVente,
                        $stockMinimum,
                        $categorieId
                    );

            if ($updated) {

                header(
                    'Location: /vente/public/products.php'
                );

                exit;

            } else {

                $error =
                    'Impossible de modifier le produit.';
            }
        }
    }

    require_once __DIR__
    
    . '/../Views/edit-product.php';
}
public function delete(
    int $id
): void {

    $product =
        $this->productService
            ->getProductById($id);

    if (!$product) {

        http_response_code(404);

        echo 'Produit introuvable.';

        exit;
    }

    $this->productService
        ->deleteProduct($id);

    header(
        'Location: /vente/public/products.php'
    );

    exit;
}
}