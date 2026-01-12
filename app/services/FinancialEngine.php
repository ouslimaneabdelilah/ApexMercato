<?php

namespace App\Services;

use App\Core\Database\DatabaseInterface;
use App\Models\Contrat;
use App\Models\Equipe;
use App\Models\Transfert;
use App\Repositories\EquipeRepository;
use App\Repositories\JoueurRepository;
use App\Repositories\CoachRepository;
use App\Repositories\ContratRepository;
use App\Repositories\TransfertRepository;
use PDO;
use Exception;

final class FinancialEngine
{
    public function __construct(
        private DatabaseInterface $db,
        private EquipeRepository $equipeRepo,
        private TransfertRepository $transfertRepo,
        private JoueurRepository $joueurRepo,
        private CoachRepository $coachRepo,
        private ContratRepository $contratRepo
    ) {}

    public function processTransfer(Transfert $transfert, Equipe $buyer, Equipe $seller, array $newContractData): void
    {
        $pdo = $this->db->connect();

        if ($buyer->getBudget() < $transfert->getMontant()) {
            $transfert->setStatus('rejected');
            $this->transfertRepo->save($transfert);
            throw new Exception("Transfert rejected: Insufficient funds for " . $buyer->getName());
        }

        try {
            if (!$pdo->inTransaction()) {
                $pdo->beginTransaction();
            }

            $buyer->setBudget($buyer->getBudget() - $transfert->getMontant());
            $seller->setBudget($seller->getBudget() + $transfert->getMontant());

            $this->equipeRepo->update($buyer);
            $this->equipeRepo->update($seller);

            if ($transfert->getJoueurId()) {
                $joueur = $this->joueurRepo->findById($transfert->getJoueurId());
                if ($joueur) {
                    $joueur->setEquipe($buyer);
                    $this->joueurRepo->update($joueur);

                    $activeContracts = $this->contratRepo->findActiveContracts($joueur->getId(), 'joueur');
                    foreach ($activeContracts as $contract) {
                        $contract->setDateEnd($transfert->getDateTransfert());
                        $this->contratRepo->update($contract);
                    }

                    $newContract = new Contrat(
                        (float)$newContractData['montant'],
                        $newContractData['start_date'],
                        $newContractData['end_date']
                    );
                    $newContract->setJoueur($joueur);
                    $this->contratRepo->save($newContract);
                }
            } elseif ($transfert->getCoachId()) {
                $coach = $this->coachRepo->findById($transfert->getCoachId());
                if ($coach) {
                    if (method_exists($coach, 'setEquipe')) {
                        $coach->setEquipe($buyer);
                        $this->coachRepo->update($coach);
                    }

                    $activeContracts = $this->contratRepo->findActiveContracts($coach->getId(), 'coach');
                    foreach ($activeContracts as $contract) {
                        $contract->setDateEnd($transfert->getDateTransfert());
                        $this->contratRepo->update($contract);
                    }

                    $newContract = new Contrat(
                        (float)$newContractData['montant'],
                        $newContractData['start_date'],
                        $newContractData['end_date']
                    );
                    $newContract->setCoach($coach);
                    $this->contratRepo->save($newContract);
                }
            }

            $transfert->setStatus('completed');
            $this->transfertRepo->save($transfert);

            $pdo->commit();
        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($transfert->getStatus() !== 'rejected') {
        
            }
            throw $e;
        }
    }
}
