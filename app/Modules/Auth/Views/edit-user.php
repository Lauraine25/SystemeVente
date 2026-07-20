<?php

/** @var array $user */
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
        Modifier un utilisateur
    </title>

</head>

<body>

    <h1>
        Modifier un utilisateur
    </h1>
    <?php if (!empty($error)): ?>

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
                value="<?= htmlspecialchars(
                    $user['nom']
                ) ?>"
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
                value="<?= htmlspecialchars(
                    $user['email']
                ) ?>"
                required
            >

        </div>

        <br>

        <div>

            <label for="password">
                Nouveau mot de passe
            </label>

            <input
                type="password"
                id="password"
                name="password"
            >

            <small>
                Laissez vide pour conserver l'ancien mot de passe.
            </small>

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

                <option
                    value="1"
                    <?= $user['role_id'] == 1
                        ? 'selected'
                        : '' ?>
                >
                    Administrateur
                </option>

                <option
                    value="2"
                    <?= $user['role_id'] == 2
                        ? 'selected'
                        : '' ?>
                >
                    Magasinier
                </option>

                <option
                    value="3"
                    <?= $user['role_id'] == 3
                        ? 'selected'
                        : '' ?>
                >
                    Vendeur
                </option>

                <option
                    value="4"
                    <?= $user['role_id'] == 4
                        ? 'selected'
                        : '' ?>
                >
                    Caissier
                </option>

            </select>

        </div>

        <br>

        <button type="submit">
            Enregistrer les modifications
        </button>

    </form>

    <br>

    <a href="/vente/public/users.php">
        Retour à la liste
    </a>

</body>

</html>