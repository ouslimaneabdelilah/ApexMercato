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
        return $this->em->findAll($this->getEntityClass(), ['joueur', 'coach']);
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

    public function findActiveContracts(int $entityId, string $type = 'joueur'): array
    {
        $column = $type === 'joueur' ? 'joueur_id' : 'coach_id';
        $sql = "SELECT * FROM contrats WHERE {$column} = :id AND (date_end IS NULL OR date_end > NOW())";

        $stmt = $this->em->getConnection()->connect()->prepare($sql);
        $stmt->execute(['id' => $entityId]);

        $contracts = [];
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        foreach ($rows as $row) {
            $contrat = new Contrat();
            $this->em->getHydrator()->hydrate($contrat, $row);
            $contracts[] = $contrat;
        }

        return $contracts;
    }
}
