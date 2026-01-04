<?php

namespace App\Repositories;

use App\Core\Orm\EntityManager;

abstract class BaseRepository
{
    public function __construct(protected EntityManager $em) {}
    abstract protected function getEntityClass(): string;
}
