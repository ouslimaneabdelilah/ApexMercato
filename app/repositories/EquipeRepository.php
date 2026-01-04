<?php
namespace App\Repositories;

use App\Models\Equipe;

class EquipeRepository extends BaseRepository {
    protected function getEntityClass(): string {
        return Equipe::class;
    }
}