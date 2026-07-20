<?php

/** @var array $ventes */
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
        Enregistrer un paiement
    </title>

</head>

<body>

    <h1>
        Enregistrer un paiement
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

            <label for="vente_id">
                Vente
            </label>

            <select
                id="vente_id"
                name="vente_id"
                required
            >

                <option value="">
                    Sélectionner une vente
                </option>

                <?php foreach (
                    $ventes
                    as $vente
                ): ?>

                    <option
                        value="<?= $vente['id'] ?>"
                    >

                        <?= htmlspecialchars(
                            $vente['reference']
                        ) ?>

                        -
                        Montant :

                        <?= number_format(
                            $vente['montant_total'],
                            2,
                            ',',
                            ' '
                        ) ?>

                    </option>

                <?php endforeach; ?>

            </select>

        </div>

        <br>

        <div>

            <label for="montant">
                Montant payé
            </label>

            <input
                type="number"
                id="montant"
                name="montant"
                min="0.01"
                step="0.01"
                required
            >

        </div>

        <br>

        <div>

            <label for="mode_paiement">
                Mode de paiement
            </label>

            <select
                id="mode_paiement"
                name="mode_paiement"
                required
            >

                <option value="">
                    Sélectionner
                </option>

                <option value="especes">
                    Espèces
                </option>

                <option value="mobile_money">
                    Mobile Money
                </option>

                <option value="carte">
                    Carte bancaire
                </option>

                <option value="virement">
                    Virement bancaire
                </option>

            </select>

        </div>

        <br>

        <button type="submit">
            Enregistrer le paiement
        </button>

    </form>

    <br>

    <a href="/vente/public/paiements.php">
        Voir l'historique des paiements
    </a>

</body>

</html>