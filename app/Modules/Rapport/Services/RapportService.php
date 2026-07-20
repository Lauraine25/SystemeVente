<?php

namespace App\Modules\Rapport\Services;

use App\Modules\Rapport\Repositories\RapportRepository;

class RapportService
{
    private RapportRepository
        $rapportRepository;

    public function __construct(
        RapportRepository
            $rapportRepository
    ) {
        $this->rapportRepository =
            $rapportRepository;
    }

    public function getDashboardData(): array
    {
        return [
            'total_ventes' =>
                $this->rapportRepository
                    ->getTotalVentes(),

            'nombre_ventes' =>
                $this->rapportRepository
                    ->getNombreVentes(),

            'total_approvisionnements' =>
                $this->rapportRepository
                    ->getTotalApprovisionnements(),

            'total_paiements' =>
                $this->rapportRepository
                    ->getTotalPaiements(),

            'produits_stock_faible' =>
                $this->rapportRepository
                    ->getProduitsStockFaible(),

            'ventes_recentes' =>
                $this->rapportRepository
                    ->getVentesRecentes(),

            'paiements_recents' =>
                $this->rapportRepository
                    ->getPaiementsRecents()
        ];
    }
}