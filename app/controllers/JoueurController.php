<?php
namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Core\Http\Middleware\AuthMiddleware;
use App\Repositories\JoueurRepository;

class JoueurController {
    public function __construct(private JoueurRepository $joueurRepo) {}

    #[Route('/joueurs', 'GET')]
    public function index() {
        echo "abdelilah";
    }

    #[Route('/joueur/{id}', 'GET')]
    public function show(int $id) {
    }

    #[Route('/joueur', 'POST')]
    public function store() {
        
    }

    #[Route('/joueur/{id}', 'DELETE')]
    public function destroy(int $id) {
    }
}