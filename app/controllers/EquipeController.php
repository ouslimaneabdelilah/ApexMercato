<?php
namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Core\Http\Middleware\AuthMiddleware;
use App\Repositories\EquipeRepository;


class EquipeController {
    public function __construct(private EquipeRepository $equipeRepo) {}

    #[Route('/equipes', 'GET')]
    public function index() {
    }

    #[Route('/equipe/{id}', 'GET')]
    public function show(int $id) {
        
    }

    #[Route('/equipe', 'POST')]
    public function store() {
        
    }

    #[Route('/equipe/{id}', 'POST')]
    public function update(int $id) {
       
    }

    #[Route('/equipe/{id}', 'DELETE')]
    public function destroy(int $id) {
    }
}