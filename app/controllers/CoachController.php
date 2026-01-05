<?php
namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Core\Http\Middleware\AuthMiddleware;
use App\Repositories\CoachRepository;
class CoachController {
    public function __construct(private CoachRepository $coachRepo) {}

    public function index() {
    }

    public function show(int $id) {
    }

    public function store() {
        
    }
}