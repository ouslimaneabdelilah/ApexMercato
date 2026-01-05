<?php
namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Core\Http\Middleware\AuthMiddleware;
use App\Repositories\CoachRepository;
class CoachController {
    public function __construct(private CoachRepository $coachRepo) {}

    #[Route('/coaches', 'GET')]
    public function index() {
    }

    #[Route('/coach/{id}', 'GET')]
    public function show(int $id) {
    }

    #[Route('/coach', 'POST')]
    public function store() {
        
    }
}