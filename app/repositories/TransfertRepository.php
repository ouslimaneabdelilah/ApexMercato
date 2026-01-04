<?php
namespace App\Repositories;

use App\Models\Transfert;

class TransfertRepository extends BaseRepository {
    protected function getEntityClass(): string {
        return Transfert::class;
    }
}