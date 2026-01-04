<?php
namespace App\Repositories;

use App\Models\Coach;

class CoachRepository extends BaseRepository {
    protected function getEntityClass(): string {
        return Coach::class;
    }
}