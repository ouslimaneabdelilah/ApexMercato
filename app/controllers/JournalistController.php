<?php
namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Repositories\StatisticsRepository;
use App\Core\Render\View;

use App\Repositories\EquipeRepository;
use App\Repositories\JoueurRepository;
use App\Repositories\CoachRepository;
use App\Core\Http\Middleware\AuthMiddleware;
use App\Core\Http\Middleware\JournalistMiddleware;

class JournalistController {

    public function __construct(
        private StatisticsRepository $statsRepo,
        private EquipeRepository $equipeRepo,
        private JoueurRepository $joueurRepo,
        private CoachRepository $coachRepo
    ) {}

    #[Route('/journalist/dashboard', 'GET', middlewares: [AuthMiddleware::class, JournalistMiddleware::class])]
    public function dashboard() {
        $intel = $this->statsRepo->getGlobalStats();

        $transfers = $this->statsRepo->getRecentTransfers();
        foreach($transfers as $t) {
             if(!$t->getSourceTeam() && $t->getEquipeDepart()) {
                $t->setSourceTeam($this->equipeRepo->findById($t->getEquipeDepart()));
            }
            if(!$t->getDestinationTeam() && $t->getEquipeArrivee()) {
                $t->setDestinationTeam($this->equipeRepo->findById($t->getEquipeArrivee()));
            }
            if(!$t->getJoueur() && $t->getJoueurId()) {
                $t->setJoueur($this->joueurRepo->findById($t->getJoueurId()));
            }
             if(!$t->getCoach() && $t->getCoachId()) {
                $t->setCoach($this->coachRepo->findById($t->getCoachId()));
            }
        }
        $recentTransfers = array_slice($transfers, 0, 5);

        $players = $this->joueurRepo->findAll();

        $coaches = $this->coachRepo->findAll();
        $comparisonList = array_merge($players, $coaches);

        View::render('journalist/dashboard', [
            'intel' => $intel,
            'recentTransfers' => $recentTransfers,
            'players' => $players,
            'comparisonList' => $comparisonList, 
            'pageTitle' => 'Dashboard',
            'subtitle' => 'Mercato Intelligence Hub'
        ]);
    }

    #[Route('/journalist/export/generate', 'POST', middlewares: [AuthMiddleware::class, JournalistMiddleware::class])]
    public function exportReport() {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'message' => 'Export generated successfully', 'file' => 'market_report_2026.pdf']);
        exit;
    }

    #[Route('/journalist/comparison-tool', 'GET', middlewares: [AuthMiddleware::class, JournalistMiddleware::class])]
    public function comparisonTool() {
        $players = $this->joueurRepo->findAll();
        $coaches = $this->coachRepo->findAll();
        $comparisonList = array_merge($players, $coaches);
        
        View::render('journalist/comparison-tool', [
            'comparisonList' => $comparisonList,
            'pageTitle' => 'Comparison Tool',
            'subtitle' => 'Compare Players and Coaches'
        ]);
    }

    #[Route('/journalist/export', 'GET', middlewares: [AuthMiddleware::class, JournalistMiddleware::class])]
    public function export() {
        View::render('journalist/export', [
             'pageTitle' => 'Data Export',
             'subtitle' => 'Download Market Intelligence'
        ]);
    }

    #[Route('/journalist/mercato-advanced', 'GET', middlewares: [AuthMiddleware::class, JournalistMiddleware::class])]
    public function advancedMercato() {
        $players = $this->joueurRepo->findAll();
        View::render('journalist/mercato-advanced', [
            'players' => $players,
            'pageTitle' => 'Advanced Mercato',
            'subtitle' => 'Deep Dive Market Analysis'
        ]);
    }

    #[Route('/journalist/private-news', 'GET', middlewares: [AuthMiddleware::class, JournalistMiddleware::class])]
    public function privateNews() {
        $transfers = $this->statsRepo->getRecentTransfers(20);
                foreach($transfers as $t) {
            if(!$t->getSourceTeam() && $t->getEquipeDepart()) {
                $t->setSourceTeam($this->equipeRepo->findById($t->getEquipeDepart()));
            }
            if(!$t->getDestinationTeam() && $t->getEquipeArrivee()) {
                $t->setDestinationTeam($this->equipeRepo->findById($t->getEquipeArrivee()));
            }
            if(!$t->getJoueur() && $t->getJoueurId()) {
                $t->setJoueur($this->joueurRepo->findById($t->getJoueurId()));
            }
             if(!$t->getCoach() && $t->getCoachId()) {
                $t->setCoach($this->coachRepo->findById($t->getCoachId()));
            }
        }

        View::render('journalist/private-news', [
            'recentTransfers' => $transfers,
            'pageTitle' => 'Private News',
            'subtitle' => 'Exclusive Intel Feed'
        ]);
    }
}