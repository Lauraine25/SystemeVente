<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;

AuthMiddleware::handle();

RoleMiddleware::handle([
    'Administrateur'
]);

$user =
    $_SESSION['user'];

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
        Dashboard - VenteSystem
    </title>

    <link
        rel="stylesheet"
        href="/vente/public/assets/css/app.css"
    >

</head>

<body class="min-h-screen bg-black text-orange-500">

    <div class="flex min-h-screen">

        <!-- SIDEBAR -->

        <aside
            class="fixed left-0 top-0
            flex h-screen w-64
            flex-col
            border-r border-orange-500/20
            bg-black"
        >

            <!-- LOGO -->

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

            <!-- NAVIGATION -->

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
                    bg-orange-500
                    px-4 py-3
                    font-semibold
                    text-black"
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

            <!-- DECONNEXION -->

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

                        Tableau de bord

                    </p>

                    <h2
                        class="text-2xl
                        font-bold"
                    >

                        Vue d'ensemble

                    </h2>

                </div>

                <div
                    class="text-right"
                >

                    <p
                        class="font-semibold"
                    >

                        <?= htmlspecialchars(
                            $user['nom']
                        ) ?>

                    </p>

                    <p
                        class="text-sm
                        text-orange-500/60"
                    >

                        <?= htmlspecialchars(
                            $user['role_nom']
                        ) ?>

                    </p>

                </div>

            </header>

            <!-- CONTENU -->

            <section
                class="p-8"
            >

                <!-- MESSAGE DE BIENVENUE -->

                <div
                    class="mb-8
                    rounded-2xl
                    border
                    border-orange-500/20
                    bg-orange-500
                    p-8
                    text-black"
                >

                    <p
                        class="mb-2
                        text-sm
                        font-semibold
                        uppercase
                        tracking-widest"
                    >

                        Bienvenue sur VenteSystem

                    </p>

                    <h1
                        class="text-3xl
                        font-bold"
                    >

                        Bonjour,
                        <?= htmlspecialchars(
                            $user['nom']
                        ) ?>

                    </h1>

                    <p
                        class="mt-3
                        max-w-2xl
                        text-black/70"
                    >

                        Gérez efficacement vos produits,
                        approvisionnements, ventes,
                        paiements et rapports
                        depuis votre espace de gestion.

                    </p>

                </div>

                <!-- CARTES STATISTIQUES -->

                <div
                    class="mb-8
                    grid
                    grid-cols-1
                    gap-6
                    md:grid-cols-2
                    xl:grid-cols-4"
                >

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

                            Produits

                        </p>

                        <p
                            class="mt-3
                            text-3xl
                            font-bold"
                        >

                            —

                        </p>

                        <p
                            class="mt-2
                            text-xs
                            text-orange-500/50"
                        >

                            Produits enregistrés

                        </p>

                    </div>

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

                            Ventes

                        </p>

                        <p
                            class="mt-3
                            text-3xl
                            font-bold"
                        >

                            —

                        </p>

                        <p
                            class="mt-2
                            text-xs
                            text-orange-500/50"
                        >

                            Ventes enregistrées

                        </p>

                    </div>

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

                            Paiements

                        </p>

                        <p
                            class="mt-3
                            text-3xl
                            font-bold"
                        >

                            —

                        </p>

                        <p
                            class="mt-2
                            text-xs
                            text-orange-500/50"
                        >

                            Paiements enregistrés

                        </p>

                    </div>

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

                            Rapports

                        </p>

                        <p
                            class="mt-3
                            text-3xl
                            font-bold"
                        >

                            →

                        </p>

                        <a
                            href="/vente/public/rapport.php"
                            class="mt-2
                            inline-block
                            text-sm
                            underline"
                        >

                            Consulter les rapports

                        </a>

                    </div>

                </div>

                <!-- ACCES RAPIDES -->

                <div>

                    <h2
                        class="mb-4
                        text-xl
                        font-bold"
                    >

                        Accès rapides

                    </h2>

                    <div
                        class="grid
                        grid-cols-1
                        gap-4
                        md:grid-cols-2
                        xl:grid-cols-4"
                    >

                        <a
                            href="/vente/public/create-product.php"
                            class="rounded-xl
                            border
                            border-orange-500/20
                            p-5
                            transition
                            duration-200
                            hover:border-orange-500
                            hover:bg-orange-500
                            hover:text-black"
                        >

                            <p
                                class="font-bold"
                            >

                                Ajouter un produit

                            </p>

                            <p
                                class="mt-2
                                text-sm
                                opacity-60"
                            >

                                Enregistrer un nouveau produit

                            </p>

                        </a>

                        <a
                            href="/vente/public/create-vente.php"
                            class="rounded-xl
                            border
                            border-orange-500/20
                            p-5
                            transition
                            duration-200
                            hover:border-orange-500
                            hover:bg-orange-500
                            hover:text-black"
                        >

                            <p
                                class="font-bold"
                            >

                                Nouvelle vente

                            </p>

                            <p
                                class="mt-2
                                text-sm
                                opacity-60"
                            >

                                Enregistrer une nouvelle vente

                            </p>

                        </a>

                        <a
                            href="/vente/public/create-approvisionnement.php"
                            class="rounded-xl
                            border
                            border-orange-500/20
                            p-5
                            transition
                            duration-200
                            hover:border-orange-500
                            hover:bg-orange-500
                            hover:text-black"
                        >

                            <p
                                class="font-bold"
                            >

                                Approvisionner

                            </p>

                            <p
                                class="mt-2
                                text-sm
                                opacity-60"
                            >

                                Ajouter un approvisionnement

                            </p>

                        </a>

                        <a
                            href="/vente/public/rapport.php"
                            class="rounded-xl
                            border
                            border-orange-500/20
                            p-5
                            transition
                            duration-200
                            hover:border-orange-500
                            hover:bg-orange-500
                            hover:text-black"
                        >

                            <p
                                class="font-bold"
                            >

                                Voir les rapports

                            </p>

                            <p
                                class="mt-2
                                text-sm
                                opacity-60"
                            >

                                Consulter les statistiques

                            </p>

                        </a>

                    </div>

                </div>

            </section>

        </main>

    </div>

</body>

</html>