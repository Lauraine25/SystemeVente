<?php

namespace App\Modules\Caisse\Controllers;

use App\Modules\Caisse\Repositories\PaiementRepository;
use App\Modules\Caisse\Services\PaiementService;
use App\Modules\Vente\Repositories\VenteRepository;
use PDO;
use RuntimeException;

class PaiementController
{
    private PaiementService
        $paiementService;

    private VenteRepository
        $venteRepository;

    public function __construct(
        PDO $connection
    ) {
        $paiementRepository =
            new PaiementRepository(
                $connection
            );

        $this->paiementService =
            new PaiementService(
                $paiementRepository
            );

        $this->venteRepository =
            new VenteRepository(
                $connection
            );
    }

    public function create(): void
    {
        $error = null;

        if (
            $_SERVER['REQUEST_METHOD']
            === 'POST'
        ) {
            $venteId =
                (int) (
                    $_POST['vente_id']
                    ?? 0
                );

            $montant =
                (float) (
                    $_POST['montant']
                    ?? 0
                );

            $modePaiement =
                $_POST['mode_paiement']
                ?? '';

            if (
                $venteId <= 0
                || $montant <= 0
                || $modePaiement === ''
            ) {
                $error =
                    'Tous les champs sont obligatoires.';

            } else {

                try {

                    $paiementId =
                        $this->paiementService
                            ->createPaiement(
                                $venteId,
                                $montant,
                                $modePaiement
                            );

                    if (
                        $paiementId > 0
                    ) {
                        header(
                            'Location: /vente/public/paiements.php'
                        );

                        exit;
                    }

                } catch (
                    RuntimeException $exception
                ) {

                    $error =
                        $exception->getMessage();
                }
            }
        }

        $ventes =
            $this->venteRepository
                ->findAll();

        require_once __DIR__
            . '/../Views/create-paiement.php';
    }

    public function index(): void
    {
        $paiements =
            $this->paiementService
                ->getAllPaiements();

        require_once __DIR__
            . '/../Views/paiements.php';
    }
}
