<?php

/** @var array $categories */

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
    Gestion des catégories - VenteSystem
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
                px-4 py-3
                transition
                duration-200
                hover:bg-orange-500
                hover:text-black"
            >

                Produits

            </a>

            <a
                href="/vente/public/categories.php"
                class="rounded-lg
                bg-orange-500
                px-4 py-3
                font-semibold
                text-black"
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

                    Gestion des catégories

                </h2>

            </div>

            <a
                href="/vente/public/create-category.php"
                class="rounded-lg
                bg-orange-500
                px-5 py-3
                font-semibold
                text-black
                transition
                duration-200
                hover:bg-orange-400"
            >

                + Ajouter une catégorie

            </a>

        </header>

        <!-- CONTENU -->

        <section
            class="p-8"
        >

            <?php if (
                !empty(
                    $_SESSION['category_error']
                )
            ): ?>

                <div
                    class="mb-6
                    rounded-xl
                    border
                    border-red-500/50
                    bg-red-500/10
                    px-5 py-4
                    text-red-400"
                >

                    <?= htmlspecialchars(
                        $_SESSION[
                            'category_error'
                        ]
                    ) ?>

                </div>

                <?php unset(
                    $_SESSION[
                        'category_error'
                    ]
                ); ?>

            <?php endif; ?>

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

                        Liste des catégories

                    </h3>

                    <p
                        class="mt-1
                        text-sm
                        text-orange-500/60"
                    >

                        Organisez les produits
                        par catégorie.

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

                        Total catégories

                    </span>

                    <span
                        class="ml-2
                        font-bold"
                    >

                        <?= count(
                            $categories
                        ) ?>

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

                                    Nom

                                </th>

                                <th
                                    class="px-6 py-4
                                    font-bold"
                                >

                                    Description

                                </th>

                                <th
                                    class="px-6 py-4
                                    font-bold"
                                >

                                    Date de création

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
                                empty(
                                    $categories
                                )
                            ): ?>

                                <tr>

                                    <td
                                        colspan="5"
                                        class="px-6 py-12
                                        text-center
                                        text-orange-500/60"
                                    >

                                        Aucune catégorie
                                        enregistrée.

                                    </td>

                                </tr>

                            <?php endif; ?>

                            <?php foreach (
                                $categories
                                as $category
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
                                            $category[
                                                'id'
                                            ]
                                        ) ?>

                                    </td>

                                    <td
                                        class="px-6 py-4
                                        font-semibold"
                                    >

                                        <?= htmlspecialchars(
                                            $category[
                                                'nom'
                                            ]
                                        ) ?>

                                    </td>

                                    <td
                                        class="max-w-md
                                        px-6 py-4
                                        text-orange-500/70"
                                    >

                                        <?= htmlspecialchars(
                                            $category[
                                                'description'
                                            ]
                                            ?? ''
                                        ) ?>

                                    </td>

                                    <td
                                        class="px-6 py-4
                                        text-orange-500/70"
                                    >

                                        <?= htmlspecialchars(
                                            $category[
                                                'created_at'
                                            ]
                                            ?? ''
                                        ) ?>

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
                                                href="/vente/public/edit-category.php?id=<?= $category['id'] ?>"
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
                                                href="/vente/public/delete-category.php?id=<?= $category['id'] ?>"
                                                onclick="return confirm(
                                                    'Voulez-vous vraiment supprimer cette catégorie ?'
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
