<?php

namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Core\Http\Exception\Request;
use App\Repositories\ContratRepository;
use App\Core\Render\View;
use App\Models\Contrat;
use App\Repositories\CoachRepository;
use App\Repositories\JoueurRepository;

class ContratController
{
    public function __construct(private ContratRepository $contratRepo,private JoueurRepository $joueurRepo,private CoachRepository $CoachRepo) {}

    #[Route('/admin/contrats', 'GET')]
    public function index()
    {
        $contrats = $this->contratRepo->findAll();
        View::render('admin/contrats/index', [
            'pageTitle' => 'Contrats List',
            'contrats' => $contrats
        ]);
    }

    #[Route('/admin/contrat/{id}', 'GET')]
    public function show(int $id)
    {
        $contrat = $this->contratRepo->findById($id);
        if (!$contrat) {
            header("Location: /admin/contrats");
            exit;
        }
        View::render('admin/contrats/show', [
            'pageTitle' => 'Contrat Details',
            'contrat' => $contrat
        ]);
    }

    #[Route('/admin/contrat/create', 'GET')]
    public function create()
    {
        View::render('admin/contrats/create', [
            'pageTitle' => 'Add New Contrat'
        ]);
    }

    #[Route('/admin/contrat', 'POST')]
    public function store(Request $request)
    {
        $montant = (float)$request->input('montant');
        $dateDebut = $request->input('date_debut');
        $dateEnd = $request->input('date_end') ?? null;

        $contrat = new Contrat($montant, $dateDebut, $dateEnd);

        $joueurId = $request->input('joueur_id');
        $coachId = $request->input('coach_id');

        if ($joueurId) {
            $contrat->setJoueur($this->joueurRepo->findById($joueurId));
        }

        if ($coachId) {
            $contrat->setCoach($this->CoachRepo->findById($coachId));
        }

        if ($this->contratRepo->save($contrat)) {
            header("Location: /admin/contrats");
            exit;
        }
    }

    #[Route('/admin/contrat/edit/{id}', 'GET')]
    public function edit(int $id)
    {
        $contrat = $this->contratRepo->findById($id);
        if (!$contrat) {
            header("Location: /admin/contrats");
            exit;
        }
        View::render('admin/contrats/edit', [
            'pageTitle' => 'Edit Contrat',
            'contrat' => $contrat
        ]);
    }

    #[Route('/admin/contrat/update/{id}', 'POST')]
    public function update(int $id, Request $request)
    {
        $contrat = $this->contratRepo->findById($id);
        if (!$contrat) {
            header("Location: /admin/contrats");
            exit;
        }

        $contrat->setMontant((float)$request->input('montant'));
        $contrat->setDateDebut($request->input('date_debut'));
        $contrat->setDateEnd($request->input('date_end') ?? null);

        $joueurId = $request->input('joueur_id');
        $coachId = $request->input('coach_id');

        if ($joueurId) {
            $contrat->setJoueur($this->contratRepo->findById($joueurId));
        }

        if ($coachId) {
            $contrat->setCoach($this->CoachRepo->findById($coachId));
        }

        if ($this->contratRepo->update($contrat)) {
            header("Location: /admin/contrat/" . $id);
            exit;
        }
    }

    #[Route('/admin/contrat/delete/{id}', 'POST')]
    public function delete(int $id)
    {
        if ($this->contratRepo->delete($id)) {
            header("Location: /admin/contrats");
            exit;
        }
    }
}
