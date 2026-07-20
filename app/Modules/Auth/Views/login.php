<?php

$error = $_SESSION['error'] ?? null;

unset(
    $_SESSION['error']
);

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
    Connexion - VenteSystem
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
<main
    class="flex
    min-h-screen
    items-center
    justify-center
    px-4
    py-8"
>

    <div
        class="w-full
        max-w-md"
    >

        <!-- LOGO / TITRE -->

        <div
            class="mb-8
            text-center"
        >

            <h1
                class="text-4xl
                font-bold
                tracking-wide"
            >

                VenteSystem

            </h1>

            <p
                class="mt-2
                text-sm
                text-orange-500/60"
            >

                Système de gestion commerciale

            </p>

        </div>

        <!-- CARTE DE CONNEXION -->

        <div
            class="rounded-2xl
            border
            border-orange-500/20
            bg-black
            p-8
            shadow-2xl
            shadow-orange-500/5"
        >

            <div
                class="mb-8"
            >

                <h2
                    class="text-2xl
                    font-bold"
                >

                    Bienvenue

                </h2>

                <p
                    class="mt-2
                    text-sm
                    text-orange-500/60"
                >

                    Connectez-vous à votre compte
                    pour continuer.

                </p>

            </div>

            <!-- MESSAGE D'ERREUR -->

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
                    px-4
                    py-3
                    text-sm
                    text-red-400"
                >

                    <?= htmlspecialchars(
                        $error
                    ) ?>

                </div>

            <?php endif; ?>

            <!-- FORMULAIRE -->

            <form
                method="POST"
                action="/vente/public/login.php"
                class="space-y-6"
            >

                <!-- EMAIL -->

                <div>

                    <label
                        for="email"
                        class="mb-2
                        block
                        text-sm
                        font-semibold"
                    >

                        Adresse email

                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        autocomplete="email"
                        placeholder="exemple@email.com"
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

                <!-- MOT DE PASSE -->

                <div>

                    <label
                        for="password"
                        class="mb-2
                        block
                        text-sm
                        font-semibold"
                    >

                        Mot de passe

                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="Votre mot de passe"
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

                <!-- BOUTON -->

                <button
                    type="submit"
                    class="w-full
                    rounded-lg
                    bg-orange-500
                    px-5
                    py-3
                    font-semibold
                    text-black
                    transition
                    duration-200
                    hover:bg-orange-400
                    focus:outline-none
                    focus:ring-2
                    focus:ring-orange-500
                    focus:ring-offset-2
                    focus:ring-offset-black"
                >

                    Se connecter

                </button>

            </form>

        </div>

        <!-- PIED DE PAGE -->

        <p
            class="mt-6
            text-center
            text-xs
            text-orange-500/40"
        >

            VenteSystem © <?= date('Y') ?>

        </p>

    </div>

</main>
```

</body>

</html>
