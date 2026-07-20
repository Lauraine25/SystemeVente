<?php

/** @var array $users */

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
        Gestion des utilisateurs
    </title>

</head>

<body>

    <h1>
        Gestion des utilisateurs
    </h1>
    <p>

    <a href="/vente/public/create-user.php">
        Ajouter un utilisateur
    </a>

</p>

    <table border="1">

        <thead>

            <tr>

                <th>
                    ID
                </th>

                <th>
                    Nom
                </th>

                <th>
                    Email
                </th>

                <th>
                    Rôle
                </th>

                <th>
                    Statut
                </th>

                <th>
                    Date de création
                </th>
                <th>
                Actions
                </th>
            </tr>

        </thead>

        <tbody>

            <?php foreach ($users as $user): ?>

                <tr>

                    <td>
                        <?= htmlspecialchars(
                            $user['id']
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $user['nom']
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $user['email']
                        ) ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $user['role_nom']
                        ) ?>
                    </td>

                    <td>

                        <?php if ($user['actif']): ?>

                            Actif

                        <?php else: ?>

                            Inactif

                        <?php endif; ?>

                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $user['created_at']
                        ) ?>
                    </td>
                   <td>

    <a
        href="/vente/public/edit-user.php?id=<?= $user['id'] ?>"
    >
        Modifier
    </a>

    |

    <a
        href="/vente/public/delete-user.php?id=<?= $user['id'] ?>"
        onclick="return confirm(
            'Voulez-vous vraiment supprimer cet utilisateur ?'
        );"
    >
        Supprimer
    </a>

</td>

                </tr>

            <?php endforeach; ?>

        </tbody>

    </table>

</body>

</html>