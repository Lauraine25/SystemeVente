<?php

namespace App\Modules\Depot\Controllers;

use App\Modules\Depot\Repositories\CategoryRepository;
use App\Modules\Depot\Services\CategoryService;
use PDO;

class CategoryController
{
    private CategoryService $categoryService;

    public function __construct(
        PDO $connection
    ) {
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
        $categories =
            $this->categoryService
                ->getAllCategories();

        require_once __DIR__
            . '/../Views/categories.php';
    }

    public function create(): void
    {
        $error = null;

        if (
            $_SERVER['REQUEST_METHOD']
            === 'POST'
        ) {
            $nom = trim(
                $_POST['nom'] ?? ''
            );

            $description = trim(
                $_POST['description'] ?? ''
            );

            if ($nom === '') {

                $error =
                    'Le nom de la catégorie est obligatoire.';

            } else {

                $created =
                    $this->categoryService
                        ->createCategory(
                            $nom,
                            $description !== ''
                                ? $description
                                : null
                        );

                if ($created) {

                    header(
                        'Location: /vente/public/categories.php'
                    );

                    exit;

                } else {

    $error =
        'Cette catégorie existe déjà.';
}
            }
        }

        require_once __DIR__
            . '/../Views/create-category.php';
    }
    public function edit(
    int $id
): void {

    $category =
        $this->categoryService
            ->getCategoryById($id);

    if (!$category) {

        http_response_code(404);

        echo 'Catégorie introuvable.';

        exit;
    }

    $error = null;

    if (
        $_SERVER['REQUEST_METHOD']
        === 'POST'
    ) {

        $nom = trim(
            $_POST['nom'] ?? ''
        );

        $description = trim(
            $_POST['description'] ?? ''
        );

        if ($nom === '') {

            $error =
                'Le nom de la catégorie est obligatoire.';

        } else {

            $updated =
                $this->categoryService
                    ->updateCategory(
                        $id,
                        $nom,
                        $description !== ''
                            ? $description
                            : null
                    );

            if ($updated) {

                header(
                    'Location: /vente/public/categories.php'
                );

                exit;

            } else {

                $error =
                    'Cette catégorie existe déjà.';
            }
        }
    }

    require_once __DIR__
        . '/../Views/edit-category.php';
}
public function delete(
    int $id
): void {

    $category =
        $this->categoryService
            ->getCategoryById($id);

    if (!$category) {

        http_response_code(404);

        echo 'Catégorie introuvable.';

        exit;
    }

    $deleted =
        $this->categoryService
            ->deleteCategory($id);

    if (!$deleted) {

        $_SESSION['category_error'] =
            'Impossible de supprimer cette catégorie car elle est utilisée par un ou plusieurs produits.';

    }

    header(
        'Location: /vente/public/categories.php'
    );

    exit;
}
}