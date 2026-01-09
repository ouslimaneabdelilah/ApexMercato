<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use App\Models\Contrat;

class ContratRepository extends BaseRepository
{
    protected function getEntityClass(): string
    {
        return Contrat::class;
    }

    public function findAll(): array
    {
        return $this->em->findAll($this->getEntityClass());
    }

    public function findById(int $id): ?Contrat
    {
        return $this->em->find($id, $this->getEntityClass());
    }

    public function save(Contrat $contrat)
    {
        return $this->em->save($contrat);
    }

    public function update(Contrat $contrat)
    {
        return $this->em->update($contrat);
    }

    public function delete(int $id)
    {
        return $this->em->delete($id, $this->getEntityClass());
    }
}
