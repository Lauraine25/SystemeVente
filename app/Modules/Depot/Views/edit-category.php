<?php

/** @var array $category */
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
    Modifier une catégorie - VenteSystem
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

        <header
            class="border-b
            border-orange-500/20
            px-8 py-5"
        >

            <p
                class="text-sm
                text-orange-500/60"
            >

                Dépôt / Catégories

            </p>

            <h2
                class="text-2xl
                font-bold"
            >

                Modifier une catégorie

            </h2>

        </header>

        <section
            class="p-8"
        >

            <div
                class="max-w-3xl"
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

                            Informations de la catégorie

                        </h3>

                        <p
                            class="mt-1
                            text-sm
                            text-orange-500/60"
                        >

                            Modifiez les informations
                            de la catégorie sélectionnée.

                        </p>

                    </div>

                    <form
                        method="POST"
                        action=""
                        class="space-y-6"
                    >

                        <div>

                            <label
                                for="nom"
                                class="mb-2
                                block
                                text-sm
                                font-semibold"
                            >

                                Nom de la catégorie

                            </label>

                            <input
                                type="text"
                                id="nom"
                                name="nom"
                                value="<?= htmlspecialchars(
                                    $category['nom']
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
                                rows="5"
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
                                $category[
                                    'description'
                                ] ?? ''
                            ) ?></textarea>

                        </div>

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
                                href="/vente/public/categories.php"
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
