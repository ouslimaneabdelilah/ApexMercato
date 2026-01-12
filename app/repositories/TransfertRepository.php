<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use App\Models\Transfert;

class TransfertRepository extends BaseRepository
{
    protected function getEntityClass(): string
    {
        return Transfert::class;
    }

    public function findAll(): array
    {
        return $this->em->findAll($this->getEntityClass(), ['joueur', 'coach', 'sourceTeam', 'destinationTeam']);
    }

    public function findById(int $id): ?Transfert
    {
        return $this->em->find($id, $this->getEntityClass());
    }

    public function save(Transfert $transfert)
    {
        return $this->em->save($transfert);
    }

    public function update(Transfert $transfert)
    {
        return $this->em->update($transfert);
    }

    public function delete(int $id)
    {
        return $this->em->delete($id, $this->getEntityClass());
    }
}
