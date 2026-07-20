<?php

/** @var array $products */

?>

<!DOCTYPE html>

<html lang="fr">

<head>

```
<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>
    Gestion des produits - VenteSystem
</title>

<link
    rel="stylesheet"
    href="/vente/public/assets/css/app.css"
>
```

</head>

<body class="min-h-screen bg-black text-orange-500">

```
<div class="flex min-h-screen">

    <!-- SIDEBAR -->

    <aside
        class="fixed left-0 top-0
        flex h-screen w-64
        flex-col
        border-r border-orange-500/20
        bg-black"
    >

        <div
            class="border-b
            border-orange-500/20
            px-6 py-6"
        >

            <h1
                class="text-xl
                font-bold
                tracking-wide"
            >

                VenteSystem

            </h1>

            <p
                class="mt-1
                text-xs
                text-orange-500/60"
            >

                Gestion commerciale

            </p>

        </div>

        <nav
            class="flex
            flex-1
            flex-col
            gap-2
            p-4"
        >

            <a
                href="/vente/public/dashboard.php"
                class="rounded-lg
                px-4 py-3
                transition
                duration-200
                hover:bg-orange-500
                hover:text-black"
            >

                Dashboard

            </a>

            <a
                href="/vente/public/products.php"
                class="rounded-lg
                bg-orange-500
                px-4 py-3
                font-semibold
                text-black"
            >

                Produits

            </a>

            <a
                href="/vente/public/categories.php"
                class="rounded-lg
                px-4 py-3
                transition
                duration-200
                hover:bg-orange-500
                hover:text-black"
            >

                Catégories

            </a>

            <a
                href="/vente/public/approvisionnements.php"
                class="rounded-lg
                px-4 py-3
                transition
                duration-200
                hover:bg-orange-500
                hover:text-black"
            >

                Approvisionnements

            </a>

            <a
                href="/vente/public/ventes.php"
                class="rounded-lg
                px-4 py-3
                transition
                duration-200
                hover:bg-orange-500
                hover:text-black"
            >

                Ventes

            </a>

            <a
                href="/vente/public/paiements.php"
                class="rounded-lg
                px-4 py-3
                transition
                duration-200
                hover:bg-orange-500
                hover:text-black"
            >

                Caisse

            </a>

            <a
                href="/vente/public/rapport.php"
                class="rounded-lg
                px-4 py-3
                transition
                duration-200
                hover:bg-orange-500
                hover:text-black"
            >

                Rapports

            </a>

            <a
                href="/vente/public/users.php"
                class="rounded-lg
                px-4 py-3
                transition
                duration-200
                hover:bg-orange-500
                hover:text-black"
            >

                Utilisateurs

            </a>

        </nav>

        <div
            class="border-t
            border-orange-500/20
            p-4"
        >

            <a
                href="/vente/public/logout.php"
                class="block
                rounded-lg
                border
                border-orange-500
                px-4 py-3
                text-center
                transition
                duration-200
                hover:bg-orange-500
                hover:text-black"
            >

                Se déconnecter

            </a>

        </div>

    </aside>

    <!-- CONTENU PRINCIPAL -->

    <main
        class="ml-64
        min-h-screen
        flex-1"
    >

        <!-- TOPBAR -->

        <header
            class="flex
            items-center
            justify-between
            border-b
            border-orange-500/20
            px-8 py-5"
        >

            <div>

                <p
                    class="text-sm
                    text-orange-500/60"
                >

                    Dépôt

                </p>

                <h2
                    class="text-2xl
                    font-bold"
                >

                    Gestion des produits

                </h2>

            </div>

            <a
                href="/vente/public/create-product.php"
                class="rounded-lg
                bg-orange-500
                px-5 py-3
                font-semibold
                text-black
                transition
                duration-200
                hover:bg-orange-400"
            >

                + Ajouter un produit

            </a>

        </header>

        <!-- CONTENU -->

        <section
            class="p-8"
        >

            <!-- EN-TÊTE -->

            <div
                class="mb-6
                flex
                items-center
                justify-between"
            >

                <div>

                    <h3
                        class="text-xl
                        font-bold"
                    >

                        Liste des produits

                    </h3>

                    <p
                        class="mt-1
                        text-sm
                        text-orange-500/60"
                    >

                        Consultez et gérez les produits
                        disponibles dans votre stock.

                    </p>

                </div>

                <div
                    class="rounded-lg
                    border
                    border-orange-500/20
                    px-4 py-3"
                >

                    <span
                        class="text-sm
                        text-orange-500/60"
                    >

                        Total produits

                    </span>

                    <span
                        class="ml-2
                        font-bold"
                    >

                        <?= count($products) ?>

                    </span>

                </div>

            </div>

            <!-- TABLEAU -->

            <div
                class="overflow-hidden
                rounded-2xl
                border
                border-orange-500/20"
            >

                <div
                    class="overflow-x-auto"
                >

                    <table
                        class="w-full
                        text-left
                        text-sm"
                    >

                        <thead
                            class="border-b
                            border-orange-500/20
                            bg-orange-500
                            text-black"
                        >

                            <tr>

                                <th
                                    class="px-6 py-4
                                    font-bold"
                                >

                                    ID

                                </th>

                                <th
                                    class="px-6 py-4
                                    font-bold"
                                >

                                    Produit

                                </th>

                                <th
                                    class="px-6 py-4
                                    font-bold"
                                >

                                    Référence

                                </th>

                                <th
                                    class="px-6 py-4
                                    font-bold"
                                >

                                    Catégorie

                                </th>

                                <th
                                    class="px-6 py-4
                                    font-bold"
                                >

                                    Prix d'achat

                                </th>

                                <th
                                    class="px-6 py-4
                                    font-bold"
                                >

                                    Prix de vente

                                </th>

                                <th
                                    class="px-6 py-4
                                    font-bold"
                                >

                                    Stock

                                </th>

                                <th
                                    class="px-6 py-4
                                    font-bold"
                                >

                                    Statut

                                </th>

                                <th
                                    class="px-6 py-4
                                    text-center
                                    font-bold"
                                >

                                    Actions

                                </th>

                            </tr>

                        </thead>

                        <tbody
                            class="divide-y
                            divide-orange-500/10"
                        >

                            <?php if (
                                empty($products)
                            ): ?>

                                <tr>

                                    <td
                                        colspan="9"
                                        class="px-6 py-12
                                        text-center
                                        text-orange-500/60"
                                    >

                                        Aucun produit
                                        enregistré.

                                    </td>

                                </tr>

                            <?php endif; ?>

                            <?php foreach (
                                $products
                                as $product
                            ): ?>

                                <tr
                                    class="transition
                                    duration-200
                                    hover:bg-orange-500/5"
                                >

                                    <td
                                        class="px-6 py-4"
                                    >

                                        <?= htmlspecialchars(
                                            $product['id']
                                        ) ?>

                                    </td>

                                    <td
                                        class="px-6 py-4
                                        font-semibold"
                                    >

                                        <?= htmlspecialchars(
                                            $product['nom']
                                        ) ?>

                                    </td>

                                    <td
                                        class="px-6 py-4
                                        text-orange-500/70"
                                    >

                                        <?= htmlspecialchars(
                                            $product[
                                                'reference'
                                            ]
                                        ) ?>

                                    </td>

                                    <td
                                        class="px-6 py-4"
                                    >

                                        <?= htmlspecialchars(
                                            $product[
                                                'categorie_nom'
                                            ]
                                        ) ?>

                                    </td>

                                    <td
                                        class="px-6 py-4"
                                    >

                                        <?= number_format(
                                            $product[
                                                'prix_achat'
                                            ],
                                            2,
                                            ',',
                                            ' '
                                        ) ?>

                                    </td>

                                    <td
                                        class="px-6 py-4
                                        font-semibold"
                                    >

                                        <?= number_format(
                                            $product[
                                                'prix_vente'
                                            ],
                                            2,
                                            ',',
                                            ' '
                                        ) ?>

                                    </td>

                                    <td
                                        class="px-6 py-4
                                        font-bold"
                                    >

                                        <?= htmlspecialchars(
                                            $product[
                                                'stock'
                                            ]
                                        ) ?>

                                    </td>

                                    <td
                                        class="px-6 py-4"
                                    >

                                        <?php if (
                                            $product[
                                                'stock'
                                            ]
                                            <=
                                            $product[
                                                'stock_minimum'
                                            ]
                                        ): ?>

                                            <span
                                                class="inline-flex
                                                rounded-full
                                                border
                                                border-orange-500
                                                px-3 py-1
                                                text-xs
                                                font-semibold"
                                            >

                                                Stock faible

                                            </span>

                                        <?php else: ?>

                                            <span
                                                class="inline-flex
                                                rounded-full
                                                bg-orange-500
                                                px-3 py-1
                                                text-xs
                                                font-semibold
                                                text-black"
                                            >

                                                Stock normal

                                            </span>

                                        <?php endif; ?>

                                    </td>

                                    <td
                                        class="px-6 py-4"
                                    >

                                        <div
                                            class="flex
                                            items-center
                                            justify-center
                                            gap-3"
                                        >

                                            <a
                                                href="/vente/public/edit-product.php?id=<?= $product['id'] ?>"
                                                class="rounded-lg
                                                border
                                                border-orange-500
                                                px-3 py-2
                                                text-xs
                                                font-semibold
                                                transition
                                                duration-200
                                                hover:bg-orange-500
                                                hover:text-black"
                                            >

                                                Modifier

                                            </a>

                                            <a
                                                href="/vente/public/delete-product.php?id=<?= $product['id'] ?>"
                                                onclick="return confirm(
                                                    'Voulez-vous vraiment supprimer ce produit ?'
                                                );"
                                                class="rounded-lg
                                                border
                                                border-red-500/60
                                                px-3 py-2
                                                text-xs
                                                font-semibold
                                                text-red-400
                                                transition
                                                duration-200
                                                hover:bg-red-500
                                                hover:text-black"
                                            >

                                                Supprimer

                                            </a>

                                        </div>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </section>

    </main>

</div>
```

</body>

</html>
