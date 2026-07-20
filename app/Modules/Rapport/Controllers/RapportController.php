<?php

namespace App\Modules\Rapport\Controllers;

use App\Modules\Rapport\Repositories\RapportRepository;
use App\Modules\Rapport\Services\RapportService;
use PDO;

class RapportController
{
    private RapportService
        $rapportService;

    public function __construct(
        PDO $connection
    ) {
        $rapportRepository =
            new RapportRepository(
                $connection
            );

        $this->rapportService =
            new RapportService(
                $rapportRepository
            );
    }

    public function index(): void
    {
        $data =
            $this->rapportService
                ->getDashboardData();

        require_once __DIR__
            . '/../Views/rapport.php';
    }
}