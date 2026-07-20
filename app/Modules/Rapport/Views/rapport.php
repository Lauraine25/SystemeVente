<?php

/** @var array $data */

$totalVentes =
    $data['total_ventes'];

$nombreVentes =
    $data['nombre_ventes'];

$totalApprovisionnements =
    $data['total_approvisionnements'];

$totalPaiements =
    $data['total_paiements'];

$produitsStockFaible =
    $data['produits_stock_faible'];

$ventesRecentes =
    $data['ventes_recentes'];

$paiementsRecents =
    $data['paiements_recents'];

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
    Rapport - VenteSystem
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
                bg-orange-500
                px-4 py-3
                font-semibold
                text-black"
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

                Analyse

            </p>

            <h2
                class="text-2xl
                font-bold"
            >

                Rapport de gestion commerciale

            </h2>

        </header>

        <!-- CONTENU -->

        <section
            class="p-8"
        >

            <!-- TITRE -->

            <div
                class="mb-8"
            >

                <h3
                    class="text-xl
                    font-bold"
                >

                    Résumé général

                </h3>

                <p
                    class="mt-1
                    text-sm
                    text-orange-500/60"
                >

                    Vue globale de l'activité commerciale.

                </p>

            </div>

            <!-- CARTES STATISTIQUES -->

            <div
                class="mb-10
                grid
                gap-6
                md:grid-cols-2
                xl:grid-cols-4"
            >

                <!-- CHIFFRE D'AFFAIRES -->

                <div
                    class="rounded-2xl
                    border
                    border-orange-500/20
                    bg-orange-500
                    p-6
                    text-black"
                >

                    <p
                        class="text-sm
                        font-semibold"
                    >

                        Chiffre d'affaires

                    </p>

                    <p
                        class="mt-3
                        text-2xl
                        font-bold"
                    >

                        <?= number_format(
                            $totalVentes,
                            2,
                            ',',
                            ' '
                        ) ?>

                    </p>

                </div>

                <!-- NOMBRE DE VENTES -->

                <div
                    class="rounded-2xl
                    border
                    border-orange-500/20
                    p-6"
                >

                    <p
                        class="text-sm
                        text-orange-500/60"
                    >

                        Nombre de ventes

                    </p>

                    <p
                        class="mt-3
                        text-2xl
                        font-bold"
                    >

                        <?= $nombreVentes ?>

                    </p>

                </div>

                <!-- APPROVISIONNEMENTS -->

                <div
                    class="rounded-2xl
                    border
                    border-orange-500/20
                    p-6"
                >

                    <p
                        class="text-sm
                        text-orange-500/60"
                    >

                        Total approvisionnements

                    </p>

                    <p
                        class="mt-3
                        text-2xl
                        font-bold"
                    >

                        <?= number_format(
                            $totalApprovisionnements,
                            2,
                            ',',
                            ' '
                        ) ?>

                    </p>

                </div>

                <!-- PAIEMENTS -->

                <div
                    class="rounded-2xl
                    border
                    border-orange-500/20
                    p-6"
                >

                    <p
                        class="text-sm
                        text-orange-500/60"
                    >

                        Paiements encaissés

                    </p>

                    <p
                        class="mt-3
                        text-2xl
                        font-bold"
                    >

                        <?= number_format(
                            $totalPaiements,
                            2,
                            ',',
                            ' '
                        ) ?>

                    </p>

                </div>

            </div>

            <!-- STOCK FAIBLE -->

            <div
                class="mb-10"
            >

                <div
                    class="mb-5"
                >

                    <h3
                        class="text-xl
                        font-bold"
                    >

                        Produits en stock faible

                    </h3>

                    <p
                        class="mt-1
                        text-sm
                        text-orange-500/60"
                    >

                        Produits nécessitant un réapprovisionnement.

                    </p>

                </div>

                <div
                    class="overflow-hidden
                    rounded-2xl
                    border
                    border-orange-500/20"
                >

                    <?php if (
                        empty(
                            $produitsStockFaible
                        )
                    ): ?>

                        <div
                            class="px-6 py-10
                            text-center
                            text-orange-500/60"
                        >

                            Aucun produit en stock faible.

                        </div>

                    <?php else: ?>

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

                                            Produit

                                        </th>

                                        <th
                                            class="px-6 py-4
                                            font-bold"
                                        >

                                            Stock actuel

                                        </th>

                                        <th
                                            class="px-6 py-4
                                            font-bold"
                                        >

                                            Stock minimum

                                        </th>

                                    </tr>

                                </thead>

                                <tbody
                                    class="divide-y
                                    divide-orange-500/10"
                                >

                                    <?php foreach (
                                        $produitsStockFaible
                                        as $produit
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
                                                    $produit[
                                                        'nom'
                                                    ]
                                                ) ?>

                                            </td>

                                            <td
                                                class="px-6 py-4
                                                text-red-400"
                                            >

                                                <?= $produit[
                                                    'stock'
                                                ] ?>

                                            </td>

                                            <td
                                                class="px-6 py-4"
                                            >

                                                <?= $produit[
                                                    'stock_minimum'
                                                ] ?>

                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                    <?php endif; ?>

                </div>

            </div>

            <!-- VENTES RÉCENTES -->

            <div
                class="mb-10"
            >

                <div
                    class="mb-5"
                >

                    <h3
                        class="text-xl
                        font-bold"
                    >

                        Ventes récentes

                    </h3>

                    <p
                        class="mt-1
                        text-sm
                        text-orange-500/60"
                    >

                        Les dernières transactions enregistrées.

                    </p>

                </div>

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

                                        Date

                                    </th>

                                    <th
                                        class="px-6 py-4
                                        font-bold"
                                    >

                                        Montant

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
                                        $ventesRecentes
                                    )
                                ): ?>

                                    <tr>

                                        <td
                                            colspan="4"
                                            class="px-6 py-10
                                            text-center
                                            text-orange-500/60"
                                        >

                                            Aucune vente récente.

                                        </td>

                                    </tr>

                                <?php endif; ?>

                                <?php foreach (
                                    $ventesRecentes
                                    as $vente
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
                                                $vente[
                                                    'reference'
                                                ]
                                            ) ?>

                                        </td>

                                        <td
                                            class="px-6 py-4
                                            text-orange-500/70"
                                        >

                                            <?= htmlspecialchars(
                                                $vente[
                                                    'date_vente'
                                                ]
                                            ) ?>

                                        </td>

                                        <td
                                            class="px-6 py-4
                                            font-semibold"
                                        >

                                            <?= number_format(
                                                $vente[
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
                                                    $vente[
                                                        'statut'
                                                    ]
                                                ) ?>

                                            </span>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

            <!-- PAIEMENTS RÉCENTS -->

            <div
                class="mb-10"
            >

                <div
                    class="mb-5"
                >

                    <h3
                        class="text-xl
                        font-bold"
                    >

                        Paiements récents

                    </h3>

                    <p
                        class="mt-1
                        text-sm
                        text-orange-500/60"
                    >

                        Les derniers paiements enregistrés.

                    </p>

                </div>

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

                                        Vente

                                    </th>

                                    <th
                                        class="px-6 py-4
                                        font-bold"
                                    >

                                        Montant

                                    </th>

                                    <th
                                        class="px-6 py-4
                                        font-bold"
                                    >

                                        Mode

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
                                        $paiementsRecents
                                    )
                                ): ?>

                                    <tr>

                                        <td
                                            colspan="5"
                                            class="px-6 py-10
                                            text-center
                                            text-orange-500/60"
                                        >

                                            Aucun paiement récent.

                                        </td>

                                    </tr>

                                <?php endif; ?>

                                <?php foreach (
                                    $paiementsRecents
                                    as $paiement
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
                                                $paiement[
                                                    'vente_reference'
                                                ]
                                            ) ?>

                                        </td>

                                        <td
                                            class="px-6 py-4
                                            font-semibold"
                                        >

                                            <?= number_format(
                                                $paiement[
                                                    'montant'
                                                ],
                                                2,
                                                ',',
                                                ' '
                                            ) ?>

                                        </td>

                                        <td
                                            class="px-6 py-4"
                                        >

                                            <?= htmlspecialchars(
                                                $paiement[
                                                    'mode_paiement'
                                                ]
                                            ) ?>

                                        </td>

                                        <td
                                            class="px-6 py-4
                                            text-orange-500/70"
                                        >

                                            <?= htmlspecialchars(
                                                $paiement[
                                                    'date_paiement'
                                                ]
                                            ) ?>

                                        </td>

                                        <td
                                            class="px-6 py-4"
                                        >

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
                                                    $paiement[
                                                        'statut'
                                                    ]
                                                ) ?>

                                            </span>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>
```

</body>

</html>
