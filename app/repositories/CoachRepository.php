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

    public function findAllCoaches(): array
    {
        return $this->em->findAll($this->getEntityClass(), ['contracts']);
    }

    public function findById(int $id): ?Coach
    {
        return $this->em->find($id, $this->getEntityClass(), ['contracts']);
    }

    public function saveCoach(Coach $coach)
    {
        return $this->em->save($coach);
    }

    public function updateCoach(Coach $coach)
    {
        return $this->em->update($coach);
    }

    public function deleteCoach(int $id)
    {
        return $this->em->delete($id, $this->getEntityClass());
    }
}
