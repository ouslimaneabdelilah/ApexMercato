<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use App\Models\Joueur;

class JoueurRepository extends BaseRepository
{
    protected function getEntityClass(): string
    {
        return Joueur::class;
    }

    public function findAll(array $with = ['contracts', 'equipe']): array
    {
        return $this->em->findAll($this->getEntityClass(), $with);
    }

    public function findById(int $id, array $with = ['contracts', 'equipe']): ?Joueur
    {
        return $this->em->find($id, $this->getEntityClass(), $with);
    }

    public function save(Joueur $joueur): bool
    {
        return $this->em->save($joueur);
    }

    public function update(Joueur $joueur): bool
    {
        return $this->em->update($joueur);
    }

    public function delete(int $id): bool
    {
        return $this->em->delete($id, $this->getEntityClass());
    }
}
