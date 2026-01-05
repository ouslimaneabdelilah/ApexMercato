<?php
namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Repositories\ContratRepository;

class ContratController {
    public function __construct(private ContratRepository $contratRepo) {}

    #[Route('/contrats', 'GET')]
    public function index() {
    }

    #[Route('/contrat/{id}', 'GET')]
    public function show(int $id) {
        
    }
}