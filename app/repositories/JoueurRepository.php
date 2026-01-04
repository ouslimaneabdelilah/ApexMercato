<?php
namespace App\Repositories;

use App\Models\Joueur;

class JoueurRepository extends BaseRepository {
    protected function getEntityClass(): string {
        return Joueur::class;
    }
    
}