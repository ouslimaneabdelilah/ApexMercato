<?php
namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Core\Http\Middleware\AuthMiddleware;
use App\Repositories\EquipeRepository;


class EquipeController {
    public function __construct(private EquipeRepository $equipeRepo) {}

    public function index() {
    }

    public function show(int $id) {
        
    }

    public function store() {
        
    }

    public function update(int $id) {
       
    }

    public function destroy(int $id) {
    }
}