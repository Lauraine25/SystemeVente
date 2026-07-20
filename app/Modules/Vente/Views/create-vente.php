<?php

/** @var array $products */
/** @var string|null $error */

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Nouvelle vente
    </title>

</head>

<body>

    <h1>
        Nouvelle vente
    </h1>

    <?php if (!empty($error)): ?>

        <p>
            <?= htmlspecialchars($error) ?>
        </p>

    <?php endif; ?>

    <form
        method="POST"
        action=""
    >

        <div>

            <label for="client_id">
                ID du client (facultatif)
            </label>

            <input
                type="number"
                id="client_id"
                name="client_id"
                min="1"
            >

        </div>

        <br>

        <div>

            <label for="reference">
                Référence de la vente
            </label>

            <input
                type="text"
                id="reference"
                name="reference"
                required
            >

        </div>

        <br>

        <div>

            <label for="produit_id">
                Produit
            </label>

            <select
                id="produit_id"
                name="produit_id"
                required
            >

                <option value="">
                    Sélectionner un produit
                </option>

                <?php foreach (
                    $products
                    as $product
                ): ?>

                    <option
                        value="<?= $product['id'] ?>"
                    >

                        <?= htmlspecialchars(
                            $product['nom']
                        ) ?>

                        -
                        Stock :

                        <?= $product['stock'] ?>

                        -
                        Prix :

                        <?= $product['prix_vente'] ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <br>

        <div>

            <label for="quantite">
                Quantité
            </label>

            <input
                type="number"
                id="quantite"
                name="quantite"
                min="1"
                required
            >

        </div>

        <br>

        <div>

            <label for="prix_unitaire">
                Prix unitaire
            </label>

            <input
                type="number"
                id="prix_unitaire"
                name="prix_unitaire"
                min="0.01"
                step="0.01"
                required
            >

        </div>

        <br>

        <button type="submit">
            Enregistrer la vente
        </button>

    </form>

    <br>

    <a href="/vente/public/products.php">
        Retour aux produits
    </a>

</body>

</html>