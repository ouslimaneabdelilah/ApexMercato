<?php
namespace App\Controllers;

use App\Core\Router\Attributes\Route;
use App\Repositories\ContratRepository;

class ContratController {
    public function __construct(private ContratRepository $contratRepo) {}

    public function index() {
    }

    public function show(int $id) {
        
    }
}