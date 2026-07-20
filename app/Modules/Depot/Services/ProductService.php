<?php

namespace App\Modules\Depot\Services;

use App\Modules\Depot\Repositories\ProductRepository;

class ProductService
{
    private ProductRepository $productRepository;

    public function __construct(
        ProductRepository $productRepository
    ) {
        $this->productRepository =
            $productRepository;
    }

    public function getAllProducts(): array
    {
        return $this->productRepository
            ->findAll();
    }
    public function createProduct(
    string $nom,
    string $reference,
    ?string $description,
    float $prixAchat,
    float $prixVente,
    int $stock,
    int $stockMinimum,
    int $categorieId
): bool {
    return $this->productRepository
        ->create(
            $nom,
            $reference,
            $description,
            $prixAchat,
            $prixVente,
            $stock,
            $stockMinimum,
            $categorieId
        );
}
public function getProductById(
    int $id
): ?array {
    return $this->productRepository
        ->findById($id);
}
public function updateProduct(
    int $id,
    string $nom,
    string $reference,
    ?string $description,
    float $prixAchat,
    float $prixVente,
    int $stockMinimum,
    int $categorieId
): bool {
    return $this->productRepository
        ->update(
            $id,
            $nom,
            $reference,
            $description,
            $prixAchat,
            $prixVente,
            $stockMinimum,
            $categorieId
        );
}
public function deleteProduct(
    int $id
): bool {
    return $this->productRepository
        ->delete($id);
}
public function increaseStock(
    int $productId,
    int $quantity
): bool {
    return $this->productRepository
        ->increaseStock(
            $productId,
            $quantity
        );
}
public function decreaseStock(
    int $productId,
    int $quantity
): bool {
    return $this->productRepository
        ->decreaseStock(
            $productId,
            $quantity
        );
}
}