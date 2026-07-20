<?php

/** @var array $approvisionnements */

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
    Approvisionnements - VenteSystem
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
                bg-orange-500
                px-4 py-3
                font-semibold
                text-black"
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

                    Approvisionnements

                </h2>

            </div>

            <a
                href="/vente/public/create-approvisionnement.php"
                class="rounded-lg
                bg-orange-500
                px-5 py-3
                font-semibold
                text-black
                transition
                duration-200
                hover:bg-orange-400"
            >

                + Nouvel approvisionnement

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

                        Historique des approvisionnements

                    </h3>

                    <p
                        class="mt-1
                        text-sm
                        text-orange-500/60"
                    >

                        Consultez les entrées de stock
                        et les fournisseurs.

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

                        Total

                    </span>

                    <span
                        class="ml-2
                        font-bold"
                    >

                        <?= count(
                            $approvisionnements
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

                                    Référence

                                </th>

                                <th
                                    class="px-6 py-4
                                    font-bold"
                                >

                                    Fournisseur

                                </th>

                                <th
                                    class="px-6 py-4
                                    font-bold"
                                >

                                    Date

                                </th>

                                <th
                                    class="px-6 py-4
                                    font-bold"
                                >

                                    Montant total

                                </th>

                                <th
                                    class="px-6 py-4
                                    font-bold"
                                >

                                    Statut

                                </th>

                            </tr>

                        </thead>

                        <tbody
                            class="divide-y
                            divide-orange-500/10"
                        >

                            <?php if (
                                empty(
                                    $approvisionnements
                                )
                            ): ?>

                                <tr>

                                    <td
                                        colspan="5"
                                        class="px-6 py-12
                                        text-center
                                        text-orange-500/60"
                                    >

                                        Aucun approvisionnement
                                        enregistré.

                                    </td>

                                </tr>

                            <?php endif; ?>

                            <?php foreach (
                                $approvisionnements
                                as $approvisionnement
                            ): ?>

                                <tr
                                    class="transition
                                    duration-200
                                    hover:bg-orange-500/5"
                                >

                                    <td
                                        class="px-6 py-4
                                        font-semibold"
                                    >

                                        <?= htmlspecialchars(
                                            $approvisionnement[
                                                'reference'
                                            ]
                                        ) ?>

                                    </td>

                                    <td
                                        class="px-6 py-4"
                                    >

                                        <?= htmlspecialchars(
                                            $approvisionnement[
                                                'fournisseur_nom'
                                            ]
                                        ) ?>

                                    </td>

                                    <td
                                        class="px-6 py-4
                                        text-orange-500/70"
                                    >

                                        <?= htmlspecialchars(
                                            $approvisionnement[
                                                'date_approvisionnement'
                                            ]
                                        ) ?>

                                    </td>

                                    <td
                                        class="px-6 py-4
                                        font-semibold"
                                    >

                                        <?= number_format(
                                            $approvisionnement[
                                                'montant_total'
                                            ],
                                            2,
                                            ',',
                                            ' '
                                        ) ?>

                                    </td>

                                    <td
                                        class="px-6 py-4"
                                    >

                                        <?php if (
                                            $approvisionnement[
                                                'statut'
                                            ]
                                            ===
                                            'valide'
                                        ): ?>

                                            <span
                                                class="inline-flex
                                                rounded-full
                                                bg-orange-500
                                                px-3 py-1
                                                text-xs
                                                font-semibold
                                                text-black"
                                            >

                                                <?= htmlspecialchars(
                                                    $approvisionnement[
                                                        'statut'
                                                    ]
                                                ) ?>

                                            </span>

                                        <?php else: ?>

                                            <span
                                                class="inline-flex
                                                rounded-full
                                                border
                                                border-orange-500
                                                px-3 py-1
                                                text-xs
                                                font-semibold"
                                            >

                                                <?= htmlspecialchars(
                                                    $approvisionnement[
                                                        'statut'
                                                    ]
                                                ) ?>

                                            </span>

                                        <?php endif; ?>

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
