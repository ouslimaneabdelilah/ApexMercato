<?php
namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Core\Http\Middleware\AuthMiddleware;
use App\Repositories\JoueurRepository;

class JoueurController {
    public function __construct(private JoueurRepository $joueurRepo) {}

    public function index() {
        echo "abdelilah";
    }

    public function show(int $id) {
    }

    public function store() {
        
    }

    public function destroy(int $id) {
    }
}