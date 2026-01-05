<?php
namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Core\Http\Middleware\AuthMiddleware;
use App\Repositories\TransfertRepository;


class TransfertController {
    public function __construct(private TransfertRepository $transfertRepo) {}

    #[Route('/transferts', 'GET')]
    public function index() {
    }

    #[Route('/transfert', 'POST')]
    public function store() {
        
    }
}