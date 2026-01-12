<?php

namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Core\Http\Exception\Request;
use App\Repositories\JoueurRepository;
use App\Repositories\EquipeRepository;
use App\Repositories\ContratRepository;
use App\Models\Joueur;
use App\Models\Contrat;
use App\Core\Render\View;
use App\Core\Http\Middleware\AuthMiddleware;
use App\Core\Http\Middleware\AdminMiddleware;

class JoueurController
{
    public function __construct(
        private JoueurRepository $joueurRepo,
        private EquipeRepository $equipeRepo,
        private ContratRepository $contratRepo
    ) {}

    #[Route('/admin/joueurs', 'GET', middlewares: [AuthMiddleware::class, AdminMiddleware::class])]
    public function index()
    {
        $joueurs = $this->joueurRepo->findAll();
        View::render('admin/joueurs/index', [
            'pageTitle' => 'Liste des Joueurs',
            'joueurs' => $joueurs
        ]);
    }

    #[Route('/admin/joueur/create', 'GET', middlewares: [AuthMiddleware::class, AdminMiddleware::class])]
    public function create()
    {
        $equipes = $this->equipeRepo->findAll();

        View::render('admin/joueurs/create', [
            'pageTitle' => 'Ajouter un Joueur',
            'equipes' => $equipes,
        ]);
    }

    #[Route('/admin/joueur', 'POST', middlewares: [AuthMiddleware::class, AdminMiddleware::class])]
    public function store(Request $request)
    {
        $name = trim($request->input('name'));
        $email = trim($request->input('email'));
        $nationalite = trim($request->input('nationalite'));
        $role = trim($request->input('role'));
        $pseudo = trim($request->input('pseudo'));
        $valeur = floatval($request->input('valeur_marchande') ?? 0);
        $equipeId = $request->input('equipe_id');

        $contractData = $request->input('contrat');
        $hasContract = !empty($contractData['start_date']) || !empty($contractData['end_date']) || !empty($contractData['montant']);

        $errors = [];

        if (!$name) $errors[] = "Le nom est requis";
        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide";
        if (!$role) $errors[] = "Le rôle est requis";
        if (!$pseudo) $errors[] = "Le pseudo est requis";
        if ($hasContract) {
            if (empty($contractData['start_date'])) {
                $errors[] = "La date de début du contrat est requise";
            }
            if (empty($contractData['end_date'])) {
                $errors[] = "La date de fin du contrat est requise";
            }
            if (empty($contractData['montant']) || floatval($contractData['montant']) <= 0) {
                $errors[] = "Le montant du contrat doit être supérieur à 0";
            }

            if (!empty($contractData['start_date']) && !empty($contractData['end_date'])) {
                $startDate = strtotime($contractData['start_date']);
                $endDate = strtotime($contractData['end_date']);

                if ($endDate <= $startDate) {
                    $errors[] = "La date de fin doit être après la date de début";
                }
            }
        }

        if ($errors) {
            $equipes = $this->equipeRepo->findAll();
            View::render('admin/joueurs/create', [
                'errors' => $errors,
                'old' => $request->all(),
                'equipes' => $equipes
            ]);
            return;
        }

        $joueur = new Joueur($name, $email, $nationalite, $role, $pseudo, $valeur);

        if ($equipeId) {
            $equipe = $this->equipeRepo->findById((int)$equipeId);
            $joueur->setEquipe($equipe);
        }

        if ($this->joueurRepo->save($joueur)) {
            if ($hasContract) {
                $contrat = new Contrat(
                    floatval($contractData['montant']),
                    $contractData['start_date'],
                    $contractData['end_date'],
                    $joueur->getId()
                );
                $this->contratRepo->save($contrat);
            }

            $_SESSION['success'] = "Joueur ajouté avec succès !";
            header("Location: /admin/joueurs");
            exit;
        }
    }

    #[Route('/admin/joueur/edit/{id}', 'GET', middlewares: [AuthMiddleware::class, AdminMiddleware::class])]
    public function edit(int $id)
    {
        $joueur = $this->joueurRepo->findById($id);
        if (!$joueur) {
            $_SESSION['error'] = "Joueur introuvable.";
            header("Location: /admin/joueurs");
            exit;
        }

        $equipes = $this->equipeRepo->findAll();
        View::render('admin/joueurs/edit', [
            'pageTitle' => 'Modifier Joueur',
            'joueur' => $joueur,
            'equipes' => $equipes
        ]);
    }

    #[Route('/admin/joueur/update/{id}', 'POST', middlewares: [AuthMiddleware::class, AdminMiddleware::class])]
    public function update(int $id, Request $request)
    {
        $joueur = $this->joueurRepo->findById($id);
        if (!$joueur) {
            $_SESSION['error'] = "Joueur introuvable.";
            header("Location: /admin/joueurs");
            exit;
        }

        $name = trim($request->input('name'));
        $email = trim($request->input('email'));
        $nationalite = trim($request->input('nationalite'));
        $role = trim($request->input('role'));
        $pseudo = trim($request->input('pseudo'));
        $valeur = floatval($request->input('valeur_marchande') ?? 0);
        $equipeId = $request->input('equipe_id');

        $errors = [];
        if (!$name) $errors[] = "Le nom est requis";
        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide";
        if (!$role) $errors[] = "Le rôle est requis";
        if (!$pseudo) $errors[] = "Le pseudo est requis";

        if ($errors) {
            $equipes = $this->equipeRepo->findAll();
            View::render('admin/joueurs/edit', [
                'errors' => $errors,
                'joueur' => $joueur,
                'old' => $request->all(),
                'equipes' => $equipes
            ]);
            return;
        }

        $joueur->setName($name);
        $joueur->setEmail($email);
        $joueur->setNationalite($nationalite);
        $joueur->setRole($role);
        $joueur->setPseudo($pseudo);
        $joueur->setValeurMarchande($valeur);

        if ($equipeId) {
            $equipe = $this->equipeRepo->findById((int)$equipeId);
            $joueur->setEquipe($equipe);
        } else {
            $joueur->setEquipe(null);
        }

        if ($this->joueurRepo->update($joueur)) {
            $_SESSION['success'] = "Profil du joueur mis à jour avec succès.";
            header("Location: /admin/joueur/" . $id);
            exit;
        }
    }

    #[Route('/admin/joueur/delete/{id}', 'POST', middlewares: [AuthMiddleware::class, AdminMiddleware::class])]
    public function destroy(int $id)
    {
        if ($this->joueurRepo->delete($id)) {
            $_SESSION['success'] = "Joueur supprimé avec succès.";
            header("Location: /admin/joueurs");
            exit;
        }

        $_SESSION['error'] = "Erreur lors de la suppression du joueur.";
        header("Location: /admin/joueurs");
        exit;
    }

    #[Route('/admin/joueur/{id}', 'GET', middlewares: [AuthMiddleware::class, AdminMiddleware::class])]
    public function show(int $id)
    {
        $joueur = $this->joueurRepo->findById($id);
        if (!$joueur) {
            $_SESSION['error'] = "Joueur introuvable.";
            header("Location: /admin/joueurs");
            exit;
        }

        View::render('admin/joueurs/show', [
            'joueur' => $joueur
        ]);
    }
}
