<?php

namespace App\Repositories;

use App\Core\Orm\EntityManager;
use App\Models\Transfert;

class StatisticsRepository {
    public function __construct(private EntityManager $em) {}

    public function getGlobalStats(): array {
        $db = $this->em->getConnection()->connect();

        $stats = [];
        
        $stats['totalPlayers'] = $db->query("SELECT COUNT(*) FROM joueurs")->fetchColumn();
        $stats['totalTeams'] = $db->query("SELECT COUNT(*) FROM equipes")->fetchColumn();
        $stats['totalCoaches'] = $db->query("SELECT COUNT(*) FROM coachs")->fetchColumn();
        $stats['totalSalaries'] = $db->query("SELECT SUM(montant) FROM contrats")->fetchColumn() ?? 0;
        // $stats['totalTransferAmount'] = $db->query("SELECT SUM(montant) FROM transferts")->fetchColumn() ?? 0;

        return $stats;
    }

    public function getRecentTransfers(int $limit = 5): array {
        return $this->em->findAll(Transfert::class); 
    }
}