<?php

namespace App\Core\Orm;

use App\Core\Database\Attributes\Column;
use App\Core\Database\DatabaseInterface;
use App\Core\Database\MySQLDatabase;
use App\Core\Orm\EntityInterface;
use App\Core\Orm\QueryBuilder\QueryBuilder;
use App\Core\Orm\Services\EagerLoad;
use App\Core\Orm\Services\HydratorService;
use App\Core\Orm\Services\MetadataService;
use App\Engine\Table;
use ReflectionClass;
use PDO;

class EntityManager implements EntityInterface
{
    public function __construct(
        public DatabaseInterface $db,
        private MetadataService $metadata,
        private QueryBuilder $queryBuilder,
        private HydratorService $hydrator,
        private EagerLoad $eg
    ) {}
    public function getConnection()
    {
        return $this->db;
    }

    public function getMetadata(): MetadataService
    {
        return $this->metadata;
    }

    public function getHydrator(): HydratorService
    {
        return $this->hydrator;
    }
    public function save(object $obj)
    {
        $table = $this->metadata->getTableName($obj);
        $data = $this->metadata->getMapping($obj);
        unset($data['id']);

        [$sql, $values] = $this->queryBuilder->buildInsert($table, $data);
        return $this->db->connect()->prepare($sql)->execute($values);
    }

    public function update(object $obj)
    {
        $table = $this->metadata->getTableName($obj);
        $data = $this->metadata->getMapping($obj);
        $id = $data['id'] ?? null;
        unset($data['id']);

        if (!$id) return false;

        [$sql, $values] = $this->queryBuilder->buildUpdate($table, $data, $id);
        return $this->db->connect()->prepare($sql)->execute($values);
    }

    public function delete(int $id, string $className)
    {
        $table = $this->metadata->getTableName($className);
        return $this->db->connect()->prepare("DELETE FROM {$table} WHERE id = ?")->execute([$id]);
    }

    public function find($id, string $className, array $with = [])
    {
        $table = $this->metadata->getTableName($className);
        $stmt = $this->db->connect()->prepare("SELECT * FROM {$table} WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) return null;

        $reflection = new \ReflectionClass($className);
        $entity = $reflection->newInstanceWithoutConstructor();
        $this->hydrator->hydrate($entity, $row);

        if (!empty($with)) {
            foreach ($with as $relation) {
                $this->eg->eagerLoad([$entity], [$id], $relation, new \ReflectionClass($className));
            }
        }

        return $entity;
    }
    public function findAll(string $className, array $with = [])
    {
        $table = $this->metadata->getTableName($className);
        $stmt = $this->db->connect()->query("SELECT * FROM {$table}");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $entities = [];
        $ids = [];
        $reflection = new \ReflectionClass($className);
        foreach ($rows as $row) {
            $entity = $reflection->newInstanceWithoutConstructor();;
            $this->hydrator->hydrate($entity, $row);
            $entities[] = $entity;
            $ids[] = $row['id'];
        }

        if (!empty($with) && !empty($entities)) {
            foreach ($with as $relation) {
                $this->eg->eagerLoad($entities, $ids, $relation, new ReflectionClass($className));
            }
        }

        return $entities;
    }
}
