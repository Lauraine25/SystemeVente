<?php

/** @var array $products */
/** @var array $fournisseurs */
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
    Nouvel approvisionnement - VenteSystem
</title>

<link
    rel="stylesheet"
    href="/vente/public/assets/css/app.css"
>
```

</head>

<body
    class="min-h-screen
    bg-black
    text-orange-500"
>

```
<div
    class="flex
    min-h-screen"
>

    <!-- SIDEBAR -->

    <aside
        class="fixed
        left-0
        top-0
        flex
        h-screen
        w-64
        flex-col
        border-r
        border-orange-500/20
        bg-black"
    >

        <div
            class="border-b
            border-orange-500/20
            px-6
            py-6"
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
                px-4
                py-3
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
                px-4
                py-3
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
                px-4
                py-3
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
                px-4
                py-3
                font-semibold
                text-black"
            >

                Approvisionnements

            </a>

            <a
                href="/vente/public/ventes.php"
                class="rounded-lg
                px-4
                py-3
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
                px-4
                py-3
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
                px-4
                py-3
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
                px-4
                py-3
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
                px-4
                py-3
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
            px-8
            py-5"
        >

            <p
                class="text-sm
                text-orange-500/60"
            >

                Dépôt / Approvisionnements

            </p>

            <h2
                class="text-2xl
                font-bold"
            >

                Nouvel approvisionnement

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
                        px-5
                        py-4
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

                            Enregistrer un approvisionnement

                        </h3>

                        <p
                            class="mt-1
                            text-sm
                            text-orange-500/60"
                        >

                            Ajoutez une nouvelle entrée
                            de stock dans le système.

                        </p>

                    </div>

                    <form
                        method="POST"
                        action=""
                        class="space-y-6"
                    >

                        <!-- FOURNISSEUR -->

                        <div>

                            <label
                                for="fournisseur_id"
                                class="mb-2
                                block
                                text-sm
                                font-semibold"
                            >

                                Fournisseur

                            </label>

                            <select
                                id="fournisseur_id"
                                name="fournisseur_id"
                                required
                                class="w-full
                                rounded-lg
                                border
                                border-orange-500/30
                                bg-black
                                px-4
                                py-3
                                text-orange-500
                                outline-none
                                transition
                                duration-200
                                focus:border-orange-500
                                focus:ring-1
                                focus:ring-orange-500"
                            >

                                <option
                                    value=""
                                >

                                    Sélectionner un fournisseur

                                </option>

                                <?php foreach (
                                    $fournisseurs
                                    as $fournisseur
                                ): ?>

                                    <option
                                        value="<?= $fournisseur['id'] ?>"
                                    >

                                        <?= htmlspecialchars(
                                            $fournisseur['nom']
                                        ) ?>

                                        <?php if (
                                            !empty(
                                                $fournisseur[
                                                    'telephone'
                                                ]
                                            )
                                        ): ?>

                                            -

                                            <?= htmlspecialchars(
                                                $fournisseur[
                                                    'telephone'
                                                ]
                                            ) ?>

                                        <?php endif; ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- REFERENCE ET DATE -->

                        <div
                            class="grid
                            gap-6
                            md:grid-cols-2"
                        >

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
                                    required
                                    placeholder="Ex : APP-2026-001"
                                    class="w-full
                                    rounded-lg
                                    border
                                    border-orange-500/30
                                    bg-black
                                    px-4
                                    py-3
                                    text-orange-500
                                    outline-none
                                    transition
                                    duration-200
                                    placeholder:text-orange-500/30
                                    focus:border-orange-500
                                    focus:ring-1
                                    focus:ring-orange-500"
                                >

                            </div>

                            <div>

                                <label
                                    for="date_approvisionnement"
                                    class="mb-2
                                    block
                                    text-sm
                                    font-semibold"
                                >

                                    Date d'approvisionnement

                                </label>

                                <input
                                    type="date"
                                    id="date_approvisionnement"
                                    name="date_approvisionnement"
                                    value="<?= date(
                                        'Y-m-d'
                                    ) ?>"
                                    required
                                    class="w-full
                                    rounded-lg
                                    border
                                    border-orange-500/30
                                    bg-black
                                    px-4
                                    py-3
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

                        <!-- PRODUIT -->

                        <div>

                            <label
                                for="produit_id"
                                class="mb-2
                                block
                                text-sm
                                font-semibold"
                            >

                                Produit

                            </label>

                            <select
                                id="produit_id"
                                name="produit_id"
                                required
                                class="w-full
                                rounded-lg
                                border
                                border-orange-500/30
                                bg-black
                                px-4
                                py-3
                                text-orange-500
                                outline-none
                                transition
                                duration-200
                                focus:border-orange-500
                                focus:ring-1
                                focus:ring-orange-500"
                            >

                                <option
                                    value=""
                                >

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

                                        Stock actuel :

                                        <?= htmlspecialchars(
                                            $product['stock']
                                        ) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- QUANTITE ET PRIX -->

                        <div
                            class="grid
                            gap-6
                            md:grid-cols-2"
                        >

                            <div>

                                <label
                                    for="quantite"
                                    class="mb-2
                                    block
                                    text-sm
                                    font-semibold"
                                >

                                    Quantité

                                </label>

                                <input
                                    type="number"
                                    id="quantite"
                                    name="quantite"
                                    min="1"
                                    required
                                    placeholder="Ex : 10"
                                    class="w-full
                                    rounded-lg
                                    border
                                    border-orange-500/30
                                    bg-black
                                    px-4
                                    py-3
                                    text-orange-500
                                    outline-none
                                    transition
                                    duration-200
                                    placeholder:text-orange-500/30
                                    focus:border-orange-500
                                    focus:ring-1
                                    focus:ring-orange-500"
                                >

                            </div>

                            <div>

                                <label
                                    for="prix_unitaire"
                                    class="mb-2
                                    block
                                    text-sm
                                    font-semibold"
                                >

                                    Prix unitaire

                                </label>

                                <input
                                    type="number"
                                    id="prix_unitaire"
                                    name="prix_unitaire"
                                    min="0.01"
                                    step="0.01"
                                    required
                                    placeholder="Ex : 25.00"
                                    class="w-full
                                    rounded-lg
                                    border
                                    border-orange-500/30
                                    bg-black
                                    px-4
                                    py-3
                                    text-orange-500
                                    outline-none
                                    transition
                                    duration-200
                                    placeholder:text-orange-500/30
                                    focus:border-orange-500
                                    focus:ring-1
                                    focus:ring-orange-500"
                                >

                            </div>

                        </div>

                        <!-- RESUME -->

                        <div
                            class="rounded-xl
                            border
                            border-orange-500/20
                            bg-orange-500/5
                            p-5"
                        >

                            <p
                                class="text-sm
                                text-orange-500/60"
                            >

                                Montant total

                            </p>

                            <p
                                id="montant-total"
                                class="mt-2
                                text-2xl
                                font-bold"
                            >

                                0,00

                            </p>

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
                                px-6
                                py-3
                                font-semibold
                                text-black
                                transition
                                duration-200
                                hover:bg-orange-400"
                            >

                                Enregistrer l'approvisionnement

                            </button>

                            <a
                                href="/vente/public/approvisionnements.php"
                                class="rounded-lg
                                border
                                border-orange-500
                                px-6
                                py-3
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

<script>

    const quantiteInput =
        document.getElementById(
            'quantite'
        );

    const prixUnitaireInput =
        document.getElementById(
            'prix_unitaire'
        );

    const montantTotal =
        document.getElementById(
            'montant-total'
        );

    function calculerMontantTotal() {

        const quantite =
            parseFloat(
                quantiteInput.value
            ) || 0;

        const prixUnitaire =
            parseFloat(
                prixUnitaireInput.value
            ) || 0;

        const total =
            quantite *
            prixUnitaire;

        montantTotal.textContent =
            total.toLocaleString(
                'fr-FR',
                {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }
            );

    }

    quantiteInput.addEventListener(
        'input',
        calculerMontantTotal
    );

    prixUnitaireInput.addEventListener(
        'input',
        calculerMontantTotal
    );

</script>
```

</body>

</html>
