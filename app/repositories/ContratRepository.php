<?php
namespace App\Repositories;

use App\Models\Contrat;

class ContratRepository extends BaseRepository {
    protected function getEntityClass(): string {
        return Contrat::class;
    }
}