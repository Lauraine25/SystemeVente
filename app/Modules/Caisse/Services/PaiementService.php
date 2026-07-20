<?php

namespace App\Modules\Caisse\Services;

use App\Modules\Caisse\Repositories\PaiementRepository;

class PaiementService
{
    private PaiementRepository
        $paiementRepository;

    public function __construct(
        PaiementRepository
            $paiementRepository
    ) {
        $this->paiementRepository =
            $paiementRepository;
    }

    public function createPaiement(
        int $venteId,
        float $montant,
        string $modePaiement
    ): int {
        if (
            $montant <= 0
        ) {
            throw new \RuntimeException(
                'Le montant doit être supérieur à zéro.'
            );
        }

        $modesAutorises = [
            'especes',
            'mobile_money',
            'carte',
            'virement'
        ];

        if (
            !in_array(
                $modePaiement,
                $modesAutorises,
                true
            )
        ) {
            throw new \RuntimeException(
                'Mode de paiement invalide.'
            );
        }

        return $this->paiementRepository
            ->create(
                $venteId,
                $montant,
                $modePaiement
            );
    }

    public function getAllPaiements(): array
    {
        return $this->paiementRepository
            ->findAll();
    }
}