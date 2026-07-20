<?php

/** @var string $title */
/** @var string $content */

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
        <?= htmlspecialchars(
            $title ?? 'Gestion Commerciale'
        ) ?>
    </title>

  <link
    rel="stylesheet"
    href="/vente/public/assets/css/app.css"
>

</head>

<body>

    <div class="app-layout">

        <aside class="sidebar">

            <div class="sidebar-logo">
                LK Commercial
            </div>

            <nav class="sidebar-navigation">

                <a href="/vente/public/dashboard.php">
                    Dashboard
                </a>

                <a href="/vente/public/products.php">
                    Produits
                </a>

                <a href="/vente/public/approvisionnements.php">
                    Approvisionnements
                </a>

                <a href="/vente/public/ventes.php">
                    Ventes
                </a>

                <a href="/vente/public/paiements.php">
                    Caisse
                </a>

                <a href="/vente/public/rapport.php">
                    Rapports
                </a>

            </nav>

        </aside>

        <main class="main-content">

            <header class="topbar">

                <h1>
                    <?= htmlspecialchars(
                        $title ?? 'Gestion Commerciale'
                    ) ?>
                </h1>

                <a
                    href="/vente/public/logout.php"
                    class="logout-button"
                >
                    Déconnexion
                </a>

            </header>

            <section class="page-content">

                <?= $content ?>

            </section>

        </main>

    </div>

</body>

</html>