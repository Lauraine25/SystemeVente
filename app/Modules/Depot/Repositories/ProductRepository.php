<?php

namespace App\Modules\Depot\Repositories;

use PDO;

class ProductRepository
{
    private PDO $connection;

    public function __construct(
        PDO $connection
    ) {
        $this->connection =
            $connection;
    }

    public function findAll(): array
    {
        $sql = "
            SELECT
                produits.id,
                produits.nom,
                produits.reference,
                produits.description,
                produits.prix_achat,
                produits.prix_vente,
                produits.stock,
                produits.stock_minimum,
                produits.categorie_id,
                categories.nom AS categorie_nom,
                produits.created_at
            FROM produits
            INNER JOIN categories
                ON produits.categorie_id =
                   categories.id
            ORDER BY produits.id DESC
        ";

        $statement =
            $this->connection
                ->query($sql);

        return $statement->fetchAll(
            PDO::FETCH_ASSOC
        );
    }
    public function create(
    string $nom,
    string $reference,
    ?string $description,
    float $prixAchat,
    float $prixVente,
    int $stock,
    int $stockMinimum,
    int $categorieId
): bool {
    $sql = "
        INSERT INTO produits (
            nom,
            reference,
            description,
            prix_achat,
            prix_vente,
            stock,
            stock_minimum,
            categorie_id
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ";

    $statement =
        $this->connection->prepare($sql);

    return $statement->execute([
        $nom,
        $reference,
        $description,
        $prixAchat,
        $prixVente,
        $stock,
        $stockMinimum,
        $categorieId
    ]);
}
public function findById(
    int $id
): ?array {
    $sql = "
        SELECT
            id,
            nom,
            reference,
            description,
            prix_achat,
            prix_vente,
            stock,
            stock_minimum,
            categorie_id
        FROM produits
        WHERE id = ?
        LIMIT 1
    ";

    $statement =
        $this->connection->prepare($sql);

    $statement->execute([
        $id
    ]);

    $product =
        $statement->fetch(
            PDO::FETCH_ASSOC
        );

    return $product ?: null;
}
public function update(
    int $id,
    string $nom,
    string $reference,
    ?string $description,
    float $prixAchat,
    float $prixVente,
    int $stockMinimum,
    int $categorieId
): bool {
    $sql = "
        UPDATE produits
        SET
            nom = ?,
            reference = ?,
            description = ?,
            prix_achat = ?,
            prix_vente = ?,
            stock_minimum = ?,
            categorie_id = ?
        WHERE id = ?
    ";

    $statement =
        $this->connection->prepare($sql);

    return $statement->execute([
        $nom,
        $reference,
        $description,
        $prixAchat,
        $prixVente,
        $stockMinimum,
        $categorieId,
        $id
    ]);
}
public function delete(
    int $id
): bool {
    $sql = "
        DELETE FROM produits
        WHERE id = ?
    ";

    $statement =
        $this->connection->prepare($sql);

    return $statement->execute([
        $id
    ]);
}
public function increaseStock(
    int $productId,
    int $quantity
): bool {
    $sql = "
        UPDATE produits
        SET stock = stock + ?
        WHERE id = ?
    ";

    $statement =
        $this->connection
            ->prepare($sql);

    return $statement->execute([
        $quantity,
        $productId
    ]);
}
public function decreaseStock(
    int $productId,
    int $quantity
): bool {
    $sql = "
        UPDATE produits
        SET stock = stock - ?
        WHERE id = ?
        AND stock >= ?
    ";

    $statement =
        $this->connection
            ->prepare($sql);

    return $statement->execute([
        $quantity,
        $productId,
        $quantity
    ]);
}
}