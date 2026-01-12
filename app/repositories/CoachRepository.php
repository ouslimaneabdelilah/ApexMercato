<?php
namespace App\Repositories;

use App\Repositories\BaseRepository;
use App\Models\Coach;

class CoachRepository extends BaseRepository
{
    protected function getEntityClass(): string
    {
        return Coach::class;
    }

    public function findAll(): array
    {
        return $this->em->findAll($this->getEntityClass(), ['contracts']);
    }

    public function findById(int $id): ?Coach
    {
        return $this->em->find($id, $this->getEntityClass(), ['contracts']);
    }

    public function save(Coach $coach)
    {
        return $this->em->save($coach);
    }

    public function update(Coach $coach)
    {
        return $this->em->update($coach);
    }

    public function delete(int $id)
    {
        return $this->em->delete($id, $this->getEntityClass());
    }
}
