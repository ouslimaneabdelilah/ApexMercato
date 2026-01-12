<?php

namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Core\Http\Exception\Request;
use App\Repositories\TransfertRepository;
use App\Repositories\EquipeRepository;
use App\Repositories\JoueurRepository;
use App\Repositories\CoachRepository;
use App\Core\Render\View;
use App\Models\Transfert;
use App\Services\FinancialEngine;

class TransfertController
{
    public function __construct(
        private TransfertRepository $transfertRepo,
        private EquipeRepository $equipeRepo,
        private JoueurRepository $joueurRepo,
        private CoachRepository $coachRepo,
        private FinancialEngine $financialEngine
    ) {}

    #[Route('/admin/transferts', 'GET')]
    public function index()
    {
        $transferts = $this->transfertRepo->findAll();
        View::render('admin/transferts/index', ['transferts' => $transferts]);
    }

    #[Route('/admin/transfert/create', 'GET')]
    public function create()
    {
        $equipes = $this->equipeRepo->findAll();
        $joueurs = $this->joueurRepo->findAll();
        $coaches = $this->coachRepo->findAll();

        View::render('admin/transferts/create', [
            'equipes' => $equipes,
            'joueurs' => $joueurs,
            'coaches' => $coaches
        ]);
    }

    #[Route('/admin/transfert/{id}', 'GET')]
    public function show(int $id)
    {
        $transfert = $this->transfertRepo->findById($id);
        if (!$transfert) {
            $_SESSION['error'] = "Transfert introuvable.";
            header("Location: /admin/transferts");
            exit;
        }

        $sourceTeam = $this->equipeRepo->findById($transfert->getEquipeDepart());
        $destTeam = $this->equipeRepo->findById($transfert->getEquipeArrivee());

        $joueur = $transfert->getJoueurId() ? $this->joueurRepo->findById($transfert->getJoueurId()) : null;
        $coach = $transfert->getCoachId() ? $this->coachRepo->findById($transfert->getCoachId()) : null;

        View::render('admin/transferts/show', [
            'transfert' => $transfert,
            'sourceTeam' => $sourceTeam,
            'destTeam' => $destTeam,
            'joueur' => $joueur,
            'coach' => $coach
        ]);
    }

    #[Route('/admin/transfert/store', 'POST')]
    public function store(Request $request)
    {
        $joueurId = $request->input('joueur_id') ? (int)$request->input('joueur_id') : null;
        $coachId = $request->input('coach_id') ? (int)$request->input('coach_id') : null;

        $equipeDepart = (int)$request->input('equipe_depart_id');
        $equipeArrivee = (int)$request->input('equipe_arrivee_id');
        $montant = (float)$request->input('montant');
        $dateTransfert = $request->input('date_transfert');

        $newContractMontant = (float)$request->input('new_contract_montant');
        $newContractStart = $request->input('new_contract_start');
        $newContractEnd = $request->input('new_contract_end');

        if (!$equipeDepart || !$equipeArrivee || !$montant || !$dateTransfert || !$newContractMontant || !$newContractStart || !$newContractEnd) {
            $_SESSION['error'] = "Tous les champs (y compris le nouveau contrat) sont obligatoires.";
            header("Location: /admin/transfert/create");
            exit;
        }

        $transfert = new Transfert($equipeDepart, $equipeArrivee, $montant, $dateTransfert, $joueurId, $coachId);

        $buyer = $this->equipeRepo->findById($equipeArrivee);
        $seller = $this->equipeRepo->findById($equipeDepart);

        $newContractData = [
            'montant' => $newContractMontant,
            'start_date' => $newContractStart,
            'end_date' => $newContractEnd
        ];

        try {
            $this->financialEngine->processTransfer($transfert, $buyer, $seller, $newContractData);
            $_SESSION['success'] = "Transfert validé et contrat créé avec succès.";
            header("Location: /admin/transferts");
            exit;
        } catch (\Exception $e) {
            $_SESSION['error'] = "Résultat: " . $e->getMessage();
            header("Location: /admin/transferts"); 
        }
    }

    #[Route('/admin/transfert/edit/{id}', 'GET')]
    public function edit(int $id)
    {
        $transfert = $this->transfertRepo->findById($id);
        if (!$transfert) {
            $_SESSION['error'] = "Transfert introuvable.";
            header("Location: /admin/transferts");
            exit;
        }
        $equipes = $this->equipeRepo->findAll();
        $joueurs = $this->joueurRepo->findAll();
        $coaches = $this->coachRepo->findAll();

        View::render('admin/transferts/edit', [
            'transfert' => $transfert,
            'equipes' => $equipes,
            'joueurs' => $joueurs,
            'coaches' => $coaches
        ]);
    }

    #[Route('/admin/transfert/update/{id}', 'POST')]
    public function update(Request $request, int $id)
    {
        $transfert = $this->transfertRepo->findById($id);
        if (!$transfert) {
            $_SESSION['error'] = "Transfert introuvable.";
            header("Location: /admin/transferts");
            exit;
        }

        $equipeDepart = (int)$request->input('equipe_depart_id');
        $equipeArrivee = (int)$request->input('equipe_arrivee_id');
        $montant = (float)$request->input('montant');
        $dateTransfert = $request->input('date_transfert');
        $joueurId = $request->input('joueur_id') ? (int)$request->input('joueur_id') : null;
        $coachId = $request->input('coach_id') ? (int)$request->input('coach_id') : null;
        $newTransfert = new Transfert(
            $equipeDepart,
            $equipeArrivee,
            $montant,
            $dateTransfert,
            $joueurId,
            $coachId
        );
        $newTransfert->setId($id);

        if ($this->transfertRepo->update($newTransfert)) {
            $_SESSION['success'] = "Transfert mis à jour avec succès.";
            header("Location: /admin/transferts");
            exit;
        }
    }

    #[Route('/admin/transfert/delete/{id}', 'POST')]
    public function destroy(int $id)
    {
        if ($this->transfertRepo->delete($id)) {
            $_SESSION['success'] = "Transfert supprimé avec succès.";
        } else {
            $_SESSION['error'] = "Erreur lors de la suppression du transfert.";
        }
        header("Location: /admin/transferts");
        exit;
    }
}
