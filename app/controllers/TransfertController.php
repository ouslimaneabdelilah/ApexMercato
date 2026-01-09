<?php

namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Core\Http\Exception\Request;
use App\Repositories\TransfertRepository;
use App\Core\Render\View;
use App\Models\Transfert;

class TransfertController
{
    public function __construct(private TransfertRepository $transfertRepo) {}

    #[Route('/transferts', 'GET')]
    public function index()
    {
        $transferts = $this->transfertRepo->findAll();
        View::render('admin/transferts/index', ['transferts' => $transferts]);
    }

    #[Route('/transfert/{id}', 'GET')]
    public function show(int $id)
    {
        $transfert = $this->transfertRepo->findById($id);
        if (!$transfert) {
            header("Location: /transferts");
            exit;
        }
        View::render('admin/transferts/show', ['transfert' => $transfert]);
    }

    #[Route('/transfert', 'POST')]
    public function store(Request $request)
    {
        $joueurId = $request->input('joueur_id') ? (int)$request->input('joueur_id') : null;
        $coachId = $request->input('coach_id') ? (int)$request->input('coach_id') : null;
        $equipeDepart = (int)$request->input('equipe_depart_id');
        $equipeArrivee = (int)$request->input('equipe_arrivee_id');
        $montant = (float)$request->input('montant');
        $dateTransfert = $request->input('date_transfert');

        $transfert = new Transfert($equipeDepart, $equipeArrivee, $montant, $dateTransfert, $joueurId, $coachId);

        if ($this->transfertRepo->save($transfert)) {
            header("Location: /transferts");
            exit;
        }
    }

    #[Route('/transfert/update/{id}', 'POST')]
    public function update(Request $request, int $id)
    {
        $transfert = $this->transfertRepo->findById($id);
        if (!$transfert) {
            header("Location: /transferts");
            exit;
        }

        $transfert = new Transfert(
            (int)$request->input('equipe_depart_id'),
            (int)$request->input('equipe_arrivee_id'),
            (float)$request->input('montant'),
            $request->input('date_transfert'),
            $request->input('joueur_id') ? (int)$request->input('joueur_id') : null,
            $request->input('coach_id') ? (int)$request->input('coach_id') : null
        );

        if ($this->transfertRepo->update($transfert)) {
            header("Location: /transferts");
            exit;
        }
    }

    #[Route('/transfert/delete/{id}', 'POST')]
    public function destroy(int $id)
    {
        $this->transfertRepo->delete($id);
        header("Location: /transferts");
        exit;
    }
}
