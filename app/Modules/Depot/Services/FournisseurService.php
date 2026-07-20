<?php

namespace App\Modules\Depot\Services;

use App\Modules\Depot\Repositories\FournisseurRepository;

class FournisseurService
{
    private FournisseurRepository
        $fournisseurRepository;

    public function __construct(
        FournisseurRepository
            $fournisseurRepository
    ) {
        $this->fournisseurRepository =
            $fournisseurRepository;
    }

    public function getAllFournisseurs(): array
    {
        return $this->fournisseurRepository
            ->findAll();
    }
}