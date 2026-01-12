<?php

namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Core\Http\Exception\Request;
use App\Repositories\CoachRepository;
use App\Repositories\ContratRepository;
use App\Core\Render\View;
use App\Models\Coach;
use App\Models\Contrat;
use App\Core\Http\Middleware\AuthMiddleware;
use App\Core\Http\Middleware\AdminMiddleware;

class CoachController
{

    public function __construct(
        private CoachRepository $coachRepo,
        private ContratRepository $contratRepo
    ) {}

    #[Route('/admin/coaches', 'GET', middlewares: [AuthMiddleware::class, AdminMiddleware::class])]
    public function index()
    {
        $coaches = $this->coachRepo->findAll();


        View::render("admin/coaches/index", [
            'pageTitle' => 'Gestion des Coaches',
            'coaches' => $coaches,
            'totalCoaches' => count($coaches)
        ]);
    }

    #[Route('/admin/coach/{id}', 'GET', middlewares: [AuthMiddleware::class, AdminMiddleware::class])]
    public function show(int $id)
    {
        $coach = $this->coachRepo->findById($id);
        if (!$coach) {
            $_SESSION['error'] = "Coach introuvable.";
            header("Location: /admin/coaches");
            exit;
        }

        View::render("admin/coaches/show", [
            'pageTitle' => 'Profil Coach',
            'coach' => $coach
        ]);
    }

    #[Route('/admin/coaches/create', 'GET', middlewares: [AuthMiddleware::class, AdminMiddleware::class])]
    public function create()
    {
        View::render("admin/coaches/create", [
            'pageTitle' => 'Ajouter un Coach'
        ]);
    }

    #[Route('/admin/coaches/store', 'POST', middlewares: [AuthMiddleware::class, AdminMiddleware::class])]
    public function store(Request $request)
    {
        $name = trim($request->input('firstName') . ' ' . $request->input('lastName'));
        $email = trim($request->input('email'));
        $nationalite = trim($request->input('nationality'));
        $styleCoach = trim($request->input('style')) ?: 'Tactical';
        $experience = intval($request->input('experience') ?? 0);

        $errors = [];
        if (!$name) $errors[] = "Le nom est requis.";
        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide.";
        if (!$styleCoach) $errors[] = "Style de coaching requis.";
        if ($experience < 0) $errors[] = "Années d'expérience invalides.";

        if ($errors) {
            View::render("admin/coaches/create", [
                'pageTitle' => 'Ajouter un Coach',
                'errors' => $errors,
                'old' => $request->all()
            ]);
            return;
        }

        $contrat = null;
        if ($request->input('hasContract') === 'on') {
            $startDate = $request->input('contractStartDate');
            $endDate = $request->input('contractEndDate');
            $salary = floatval($request->input('salary'));
            if ($startDate && $endDate && $salary > 0) {
                $contrat = new Contrat($startDate, $endDate, $salary);
                $this->contratRepo->save($contrat);
            }
        }

        $coach = new Coach($name, $email, $nationalite, $styleCoach, $experience);
        if ($contrat) {
            $coach->addContrat($contrat);
        }

        if ($this->coachRepo->save($coach)) {
            $_SESSION['success'] = "Coach ajouté avec succès.";
            header("Location: /admin/coaches");
            exit;
        } else {
            $_SESSION['error'] = "Impossible d'enregistrer le coach.";
            View::render("admin/coaches/create", [
                'pageTitle' => 'Ajouter un Coach',
                'error' => "Impossible d'enregistrer le coach."
            ]);
        }
    }

    #[Route('/admin/coaches/edit/{id}', 'GET', middlewares: [AuthMiddleware::class, AdminMiddleware::class])]
    public function edit(int $id)
    {
        $coach = $this->coachRepo->findById($id);

        if (!$coach) {
            header("Location: /admin/coaches");
            exit;
        }

        View::render("admin/coaches/edit", [
            'pageTitle' => 'Modifier Coach',
            'coach' => $coach
        ]);
    }

    #[Route('/admin/coaches/update/{id}', 'POST', middlewares: [AuthMiddleware::class, AdminMiddleware::class])]
    public function update(int $id, Request $request)
    {
        $coach = $this->coachRepo->findById($id);
        if (!$coach) {
            $_SESSION['error'] = "Coach introuvable.";
            header("Location: /admin/coaches");
            exit;
        }

        $name = trim($request->input('firstName') . ' ' . $request->input('lastName'));
        $email = trim($request->input('email'));
        $nationalite = trim($request->input('nationality'));
        $styleCoach = trim($request->input('style')) ?: $coach->getStyleCoach();
        $experience = intval($request->input('experience') ?? $coach->getAnneeExperience());

        $coach->setName($name);
        $coach->setEmail($email);
        $coach->setNationalite($nationalite);
        $coach->setStyleCoach($styleCoach);
        $coach->setAnneeExperience($experience);

        $startDate = $request->input('contractStartDate');
        $endDate = $request->input('contractEndDate');
        $salary = floatval($request->input('salary'));
        if ($startDate && $endDate && $salary > 0) {
            $contrat = new Contrat($startDate, $endDate, $salary);
            $this->contratRepo->save($contrat);
            $coach->addContrat($contrat);
        }

        if ($this->coachRepo->update($coach)) {
            $_SESSION['success'] = "Profil du coach mis à jour avec succès.";
            header("Location: /admin/coach/" . $id);
            exit;
        } else {
            View::render("admin/coaches/edit", [
                'pageTitle' => 'Modifier Coach',
                'coach' => $coach,
                'error' => "Impossible de mettre à jour le coach."
            ]);
        }
    }

    #[Route('/admin/coach/delete/{id}', 'POST', middlewares: [AuthMiddleware::class, AdminMiddleware::class])]
    public function delete(int $id)
    {
        if ($this->coachRepo->delete($id)) {
            $_SESSION['success'] = "Coach supprimé avec succès.";
            header("Location: /admin/coaches");
            exit;
        } else {
            $_SESSION['error'] = "Erreur lors de la suppression du coach.";
            header("Location: /admin/coaches");
            exit;
        }
    }
}
