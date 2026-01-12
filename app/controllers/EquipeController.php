<?php

namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Core\Http\Exception\Request;
use App\Repositories\EquipeRepository;
use App\Core\Render\View;
use App\Models\Equipe;

class EquipeController
{
    public function __construct(private EquipeRepository $equipeRepo) {}

    #[Route('/admin/equipes', 'GET')]
    public function index()
    {
        $equipes = $this->equipeRepo->findAll();
        View::render('admin/equipes/index', ['equipes' => $equipes]);
    }

    #[Route('/admin/equipe/create', 'GET')]
    public function create()
    {
        View::render('admin/equipes/create');
    }

    #[Route('/admin/equipe/{id}', 'GET')]
    public function show(int $id)
    {
        $equipe = $this->equipeRepo->findById($id, true);
        if (!$equipe) {
            $_SESSION['error'] = "Équipe introuvable.";
            header("Location: /admin/equipes");
            exit;
        }
        View::render('admin/equipes/show', ['equipe' => $equipe]);
    }

    #[Route('/admin/equipe', 'POST')]
    public function store(Request $request)
    {
        $equipe = new Equipe(
            $request->input('name'),
            (float)$request->input('budget'),
            $request->input('manager') ?? ''
        );
        if ($this->equipeRepo->save($equipe)) {
            $_SESSION['success'] = "Équipe créée avec succès.";
            header("Location: /admin/equipes");
            exit;
        }
    }

    #[Route('/admin/equipe/edit/{id}', 'GET')]
    public function edit(int $id)
    {
        $equipe = $this->equipeRepo->findById($id);
        if (!$equipe) {
            $_SESSION['error'] = "Équipe introuvable.";
            header("Location: /admin/equipes");
            exit;
        }
        View::render('admin/equipes/edit', ['equipe' => $equipe]);
    }

    #[Route('/admin/equipe/update/{id}', 'POST')]
    public function update(Request $request, int $id)
    {
        $equipe = $this->equipeRepo->findById($id);
        if ($equipe) {
            $equipe->setName($request->input('name'));
            $equipe->setBudget((float)$request->input('budget'));
            $equipe->setManager($request->input('manager') ?? $equipe->getManager());

            if ($this->equipeRepo->update($equipe)) {
                $_SESSION['success'] = "Équipe mise à jour avec succès.";
            } else {
                $_SESSION['error'] = "Erreur lors de la mise à jour.";
            }
        } else {
            $_SESSION['error'] = "Équipe introuvable.";
        }

        header("Location: /admin/equipes");
        exit;
    }

    #[Route('/admin/equipe/delete/{id}', 'POST')]
    public function destroy(int $id)
    {
        if ($this->equipeRepo->delete($id)) {
            $_SESSION['success'] = "Équipe supprimée avec succès.";
        } else {
            $_SESSION['error'] = "Erreur lors de la suppression.";
        }
        header("Location: /admin/equipes");
        exit;
    }
}
