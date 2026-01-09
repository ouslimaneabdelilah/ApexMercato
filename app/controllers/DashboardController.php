<?php
namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Repositories\StatisticsRepository;
use App\Core\Render\View;

class DashboardController {

    public function __construct(private StatisticsRepository $statsRepo) {}

    #[Route('/admin/dashboard', 'GET')]
    public function adminIndex() {
        View::render('admin/dashboard', [
            'stats' => $this->statsRepo->getGlobalStats(),
            'recentTransfers' => $this->statsRepo->getRecentTransfers(3)
        ]);
    }

    #[Route('/journalist/dashboard', 'GET')]
    public function journalistIndex() {
        View::render('journalist/dashboard', [
            'intel' => $this->statsRepo->getGlobalStats(),
            'highValueTransfers' => $this->statsRepo->getRecentTransfers(5)
        ]);
    }
}