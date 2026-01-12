<?php
namespace App\Repositories;

use App\Repositories\BaseRepository;
use App\Models\Equipe;

class EquipeRepository extends BaseRepository
{
    protected function getEntityClass(): string
    {
        return Equipe::class;
    }

    public function findAll(): array
    {
        return $this->em->findAll($this->getEntityClass(), ['joueurs', 'coachs']);
    }

    public function findById(int $id, bool $withPlayers = false): ?Equipe
    {
        $relations = $withPlayers ? ['joueurs', 'coachs'] : [];
        return $this->em->find($id, $this->getEntityClass(), $relations);
    }

    public function save(Equipe $equipe)
    {
        return $this->em->save($equipe);
    }

    public function update(Equipe $equipe)
    {
        return $this->em->update($equipe);
    }

    public function delete(int $id)
    {
        return $this->em->delete($id, $this->getEntityClass());
    }
}
