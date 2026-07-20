<?php

/** @var string|null $error */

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
        Ajouter un utilisateur
    </title>

</head>

<body>

    <h1>
        Ajouter un utilisateur
    </h1>

    <?php if ($error): ?>

        <p>
            <?= htmlspecialchars($error) ?>
        </p>

    <?php endif; ?>

    <form
        method="POST"
        action=""
    >

        <div>

            <label for="nom">
                Nom
            </label>

            <input
                type="text"
                id="nom"
                name="nom"
                required
            >

        </div>

        <br>

        <div>

            <label for="email">
                Email
            </label>

            <input
                type="email"
                id="email"
                name="email"
                required
            >

        </div>

        <br>

        <div>

            <label for="password">
                Mot de passe
            </label>

            <input
                type="password"
                id="password"
                name="password"
                required
            >

        </div>

        <br>

        <div>

            <label for="role_id">
                Rôle
            </label>

            <select
                id="role_id"
                name="role_id"
                required
            >

                <option value="">
                    Sélectionner un rôle
                </option>

                <option value="1">
                    Administrateur
                </option>

                <option value="2">
                    Magasinier
                </option>

                <option value="3">
                    Vendeur
                </option>

                <option value="4">
                    Caissier
                </option>

            </select>

        </div>

        <br>

        <button type="submit">
            Créer l'utilisateur
        </button>

    </form>

    <br>

    <a href="/vente/public/users.php">
        Retour à la liste
    </a>

</body>

</html>