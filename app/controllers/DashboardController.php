<?php
namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Repositories\StatisticsRepository;
use App\Core\Render\View;

use App\Repositories\EquipeRepository;
use App\Repositories\JoueurRepository;
use App\Repositories\CoachRepository;
use App\Core\Helpers\LogFormatter;

use App\Core\Http\Middleware\AuthMiddleware;
use App\Core\Http\Middleware\JournalistMiddleware;

class DashboardController {

    public function __construct(
        private StatisticsRepository $statsRepo,
        private EquipeRepository $equipeRepo,
        private JoueurRepository $joueurRepo,
        private CoachRepository $coachRepo
    ) {}

    #[Route('/admin/dashboard', 'GET')]
    public function adminIndex() {
        View::render('admin/dashboard', [
            'stats' => $this->statsRepo->getGlobalStats(),
            'recentTransfers' => $this->statsRepo->getRecentTransfers(3)
        ]);
    }

    #[Route('/journalist/dashboard', 'GET', middlewares: [AuthMiddleware::class, JournalistMiddleware::class])]
    public function journalistIndex() {
        $transfers = $this->statsRepo->getRecentTransfers(10);
        $newsFeed = [];
        foreach($transfers as $t) {
            $source = $this->equipeRepo->findById($t->getEquipeDepart());
            $dest = $this->equipeRepo->findById($t->getEquipeArrivee());
            if($source && $dest) {
                $newsFeed[] = LogFormatter::format($t, $source, $dest);
            }
        }

        $players = $this->joueurRepo->findAll();
        $coaches = $this->coachRepo->findAll();
        $comparisonList = array_merge($players, $coaches);

        View::render('journalist/dashboard', [
            'intel' => $this->statsRepo->getGlobalStats(),
            'newsFeed' => $newsFeed,
            'recentTransfers' => $transfers,
            'comparisonList' => $comparisonList,
            'players' => $players
        ]);
    }
    #[Route('/journalist/export/generate', 'POST', middlewares: [AuthMiddleware::class, JournalistMiddleware::class])]
    public function exportReport() {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'message' => 'Export generated successfully', 'file' => 'market_report_2026.pdf']);
        exit;
    }
}