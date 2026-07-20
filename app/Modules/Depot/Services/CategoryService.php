<?php

namespace App\Modules\Depot\Services;

use App\Modules\Depot\Repositories\CategoryRepository;

class CategoryService
{
    private CategoryRepository $categoryRepository;

    public function __construct(
        CategoryRepository $categoryRepository
    ) {
        $this->categoryRepository =
            $categoryRepository;
    }

    public function getAllCategories(): array
    {
        return $this->categoryRepository
            ->findAll();
    }

    public function getCategoryById(
        int $id
    ): ?array {
        return $this->categoryRepository
            ->findById($id);
    }
    public function createCategory(
    string $nom,
    ?string $description
): bool {
    return $this->categoryRepository
        ->create(
            $nom,
            $description
        );
}
public function updateCategory(
    int $id,
    string $nom,
    ?string $description
): bool {
    return $this->categoryRepository
        ->update(
            $id,
            $nom,
            $description
        );
}
public function deleteCategory(
    int $id
): bool {
    return $this->categoryRepository
        ->delete($id);
}
}