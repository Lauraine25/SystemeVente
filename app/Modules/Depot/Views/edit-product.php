<?php

/** @var array $product */
/** @var array $categories */
/** @var string|null $error */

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
    Modifier un produit - VenteSystem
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
            class="border-b
            border-orange-500/20
            px-8 py-5"
        >

            <p
                class="text-sm
                text-orange-500/60"
            >

                Dépôt / Produits

            </p>

            <h2
                class="text-2xl
                font-bold"
            >

                Modifier un produit

            </h2>

        </header>

        <!-- CONTENU -->

        <section
            class="p-8"
        >

            <div
                class="max-w-4xl"
            >

                <?php if (
                    !empty(
                        $error
                    )
                ): ?>

                    <div
                        class="mb-6
                        rounded-xl
                        border
                        border-red-500/40
                        bg-red-500/10
                        px-5 py-4
                        text-red-400"
                    >

                        <?= htmlspecialchars(
                            $error
                        ) ?>

                    </div>

                <?php endif; ?>

                <div
                    class="rounded-2xl
                    border
                    border-orange-500/20
                    p-8"
                >

                    <div
                        class="mb-8"
                    >

                        <h3
                            class="text-xl
                            font-bold"
                        >

                            Informations du produit

                        </h3>

                        <p
                            class="mt-1
                            text-sm
                            text-orange-500/60"
                        >

                            Modifiez les informations
                            du produit sélectionné.

                        </p>

                    </div>

                    <form
                        method="POST"
                        action=""
                        class="space-y-6"
                    >

                        <!-- NOM ET RÉFÉRENCE -->

                        <div
                            class="grid
                            gap-6
                            md:grid-cols-2"
                        >

                            <div>

                                <label
                                    for="nom"
                                    class="mb-2
                                    block
                                    text-sm
                                    font-semibold"
                                >

                                    Nom du produit

                                </label>

                                <input
                                    type="text"
                                    id="nom"
                                    name="nom"
                                    value="<?= htmlspecialchars(
                                        $product['nom']
                                    ) ?>"
                                    required
                                    class="w-full
                                    rounded-lg
                                    border
                                    border-orange-500/30
                                    bg-black
                                    px-4 py-3
                                    text-orange-500
                                    outline-none
                                    transition
                                    duration-200
                                    focus:border-orange-500
                                    focus:ring-1
                                    focus:ring-orange-500"
                                >

                            </div>

                            <div>

                                <label
                                    for="reference"
                                    class="mb-2
                                    block
                                    text-sm
                                    font-semibold"
                                >

                                    Référence

                                </label>

                                <input
                                    type="text"
                                    id="reference"
                                    name="reference"
                                    value="<?= htmlspecialchars(
                                        $product['reference']
                                    ) ?>"
                                    required
                                    class="w-full
                                    rounded-lg
                                    border
                                    border-orange-500/30
                                    bg-black
                                    px-4 py-3
                                    text-orange-500
                                    outline-none
                                    transition
                                    duration-200
                                    focus:border-orange-500
                                    focus:ring-1
                                    focus:ring-orange-500"
                                >

                            </div>

                        </div>

                        <!-- DESCRIPTION -->

                        <div>

                            <label
                                for="description"
                                class="mb-2
                                block
                                text-sm
                                font-semibold"
                            >

                                Description

                            </label>

                            <textarea
                                id="description"
                                name="description"
                                rows="4"
                                class="w-full
                                resize-none
                                rounded-lg
                                border
                                border-orange-500/30
                                bg-black
                                px-4 py-3
                                text-orange-500
                                outline-none
                                transition
                                duration-200
                                focus:border-orange-500
                                focus:ring-1
                                focus:ring-orange-500"
                            ><?= htmlspecialchars(
                                $product['description']
                                ?? ''
                            ) ?></textarea>

                        </div>

                        <!-- PRIX -->

                        <div
                            class="grid
                            gap-6
                            md:grid-cols-2"
                        >

                            <div>

                                <label
                                    for="prix_achat"
                                    class="mb-2
                                    block
                                    text-sm
                                    font-semibold"
                                >

                                    Prix d'achat

                                </label>

                                <input
                                    type="number"
                                    id="prix_achat"
                                    name="prix_achat"
                                    value="<?= htmlspecialchars(
                                        $product[
                                            'prix_achat'
                                        ]
                                    ) ?>"
                                    step="0.01"
                                    min="0"
                                    required
                                    class="w-full
                                    rounded-lg
                                    border
                                    border-orange-500/30
                                    bg-black
                                    px-4 py-3
                                    text-orange-500
                                    outline-none
                                    transition
                                    duration-200
                                    focus:border-orange-500
                                    focus:ring-1
                                    focus:ring-orange-500"
                                >

                            </div>

                            <div>

                                <label
                                    for="prix_vente"
                                    class="mb-2
                                    block
                                    text-sm
                                    font-semibold"
                                >

                                    Prix de vente

                                </label>

                                <input
                                    type="number"
                                    id="prix_vente"
                                    name="prix_vente"
                                    value="<?= htmlspecialchars(
                                        $product[
                                            'prix_vente'
                                        ]
                                    ) ?>"
                                    step="0.01"
                                    min="0"
                                    required
                                    class="w-full
                                    rounded-lg
                                    border
                                    border-orange-500/30
                                    bg-black
                                    px-4 py-3
                                    text-orange-500
                                    outline-none
                                    transition
                                    duration-200
                                    focus:border-orange-500
                                    focus:ring-1
                                    focus:ring-orange-500"
                                >

                            </div>

                        </div>

                        <!-- STOCK -->

                        <div
                            class="grid
                            gap-6
                            md:grid-cols-2"
                        >

                            <div>

                                <label
                                    for="stock"
                                    class="mb-2
                                    block
                                    text-sm
                                    font-semibold"
                                >

                                    Stock actuel

                                </label>

                                <input
                                    type="number"
                                    id="stock"
                                    name="stock"
                                    value="<?= htmlspecialchars(
                                        $product[
                                            'stock'
                                        ]
                                    ) ?>"
                                    disabled
                                    class="w-full
                                    cursor-not-allowed
                                    rounded-lg
                                    border
                                    border-orange-500/10
                                    bg-orange-500/5
                                    px-4 py-3
                                    text-orange-500/50"
                                >

                                <p
                                    class="mt-2
                                    text-xs
                                    text-orange-500/50"
                                >

                                    Le stock est géré par les
                                    approvisionnements et les ventes.

                                </p>

                            </div>

                            <div>

                                <label
                                    for="stock_minimum"
                                    class="mb-2
                                    block
                                    text-sm
                                    font-semibold"
                                >

                                    Stock minimum

                                </label>

                                <input
                                    type="number"
                                    id="stock_minimum"
                                    name="stock_minimum"
                                    value="<?= htmlspecialchars(
                                        $product[
                                            'stock_minimum'
                                        ]
                                    ) ?>"
                                    min="0"
                                    required
                                    class="w-full
                                    rounded-lg
                                    border
                                    border-orange-500/30
                                    bg-black
                                    px-4 py-3
                                    text-orange-500
                                    outline-none
                                    transition
                                    duration-200
                                    focus:border-orange-500
                                    focus:ring-1
                                    focus:ring-orange-500"
                                >

                            </div>

                        </div>

                        <!-- CATÉGORIE -->

                        <div>

                            <label
                                for="categorie_id"
                                class="mb-2
                                block
                                text-sm
                                font-semibold"
                            >

                                Catégorie

                            </label>

                            <select
                                id="categorie_id"
                                name="categorie_id"
                                required
                                class="w-full
                                rounded-lg
                                border
                                border-orange-500/30
                                bg-black
                                px-4 py-3
                                text-orange-500
                                outline-none
                                transition
                                duration-200
                                focus:border-orange-500
                                focus:ring-1
                                focus:ring-orange-500"
                            >

                                <?php foreach (
                                    $categories
                                    as $category
                                ): ?>

                                    <option
                                        value="<?= $category['id'] ?>"
                                        <?= $category['id']
                                            == $product[
                                                'categorie_id'
                                            ]
                                            ? 'selected'
                                            : '' ?>
                                    >

                                        <?= htmlspecialchars(
                                            $category['nom']
                                        ) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- ACTIONS -->

                        <div
                            class="flex
                            flex-wrap
                            gap-4
                            border-t
                            border-orange-500/20
                            pt-6"
                        >

                            <button
                                type="submit"
                                class="rounded-lg
                                bg-orange-500
                                px-6 py-3
                                font-semibold
                                text-black
                                transition
                                duration-200
                                hover:bg-orange-400"
                            >

                                Enregistrer les modifications

                            </button>

                            <a
                                href="/vente/public/products.php"
                                class="rounded-lg
                                border
                                border-orange-500
                                px-6 py-3
                                font-semibold
                                transition
                                duration-200
                                hover:bg-orange-500
                                hover:text-black"
                            >

                                Annuler

                            </a>

                        </div>

                    </form>

                </div>

            </div>

        </section>

    </main>

</div>
```

</body>

</html>
