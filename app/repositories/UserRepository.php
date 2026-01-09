<?php

namespace App\Repositories;

use App\Repositories\BaseRepository;
use App\Models\User;

class UserRepository extends BaseRepository
{
    protected function getEntityClass(): string
    {
        return User::class;
    }

    public function findByEmail(string $email): ?User
    {
        $table = $this->em->getMetadata()->getTableName($this->getEntityClass());
        $db = $this->em->getConnection()->connect();
        
        $stmt = $db->prepare("SELECT * FROM {$table} WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$row) return null;

        $user = new User();
        $this->em->getHydrator()->hydrate($user, $row);
        return $user;
    }

    public function findAllUsers(): array
    {
        return $this->em->findAll($this->getEntityClass());
    }

    public function findById(int $id): ?User
    {
        return $this->em->find($id, $this->getEntityClass());
    }
    public function deleteUser(int $id){
        return $this->em->delete($id,$this->getEntityClass());
    }
}
