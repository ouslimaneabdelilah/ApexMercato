<?php

namespace App\Core\Orm\Services;

use ReflectionClass;
use App\Core\Database\Attributes\OneToMany;
use App\Core\Database\Attributes\ManyToOne;
use App\Core\Database\DatabaseInterface;
use App\Core\Database\MySQLDatabase;
use PDO;

class EagerLoad
{
    public function __construct(private DatabaseInterface $db, private HydratorService $hydrator) {}

    public function eagerLoad(array $entities, array $parentIds, string $relationName, ReflectionClass $reflection)
    {
        $prop = $reflection->getProperty($relationName);
        $prop->setAccessible(true);

        if ($attr = $prop->getAttributes(OneToMany::class)[0] ?? null) {
            $this->handleOneToMany($entities, $parentIds, $prop, $attr->newInstance());
        } elseif ($attr = $prop->getAttributes(ManyToOne::class)[0] ?? null) {
            $this->handleBelongsTo($entities, $prop, $attr->newInstance());
        }
    }

    private function handleOneToMany($entities, $parentIds, $prop, $attr)
    {
        $targetRef = new ReflectionClass($attr->targetEntity);
        $targetTable = strtolower($targetRef->getShortName()) . "s";

        $placeholders = implode(',', array_fill(0, count($parentIds), '?'));
        $sql = "SELECT * FROM {$targetTable} WHERE {$attr->mappedBy} IN ($placeholders)";

        $stmt = $this->db->connect()->prepare($sql);
        $stmt->execute($parentIds);
        $childrenData = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $grouped = [];
        foreach ($childrenData as $row) {
            $childClass = $attr->targetEntity;
            $childRef = new ReflectionClass($childClass);
            $childObj = $childRef->newInstanceWithoutConstructor();
            $this->hydrator->hydrate($childObj, $row);
            $grouped[$row[$attr->mappedBy]][] = $childObj;
        }

        foreach ($entities as $parent) {
            $ref = new ReflectionClass($parent);
            $idProp = $ref->getProperty('id');
            $idProp->setAccessible(true);
            $realId = $idProp->getValue($parent);

            $prop->setValue($parent, $grouped[$realId] ?? []);
        }
    }

    private function handleBelongsTo($entities, $prop, $attr)
    {
        $foreignIds = array_filter(array_unique(array_map(function ($e) use ($attr) {
            $ref = new ReflectionClass($e);
            $p = $ref->getProperty($attr->joinColumn);
            $p->setAccessible(true);
            return $p->getValue($e);
        }, $entities)));

        if (empty($foreignIds)) return;

        $targetRef = new ReflectionClass($attr->targetEntity);
        $targetTable = strtolower($targetRef->getShortName()) . "s";

        $placeholders = implode(',', array_fill(0, count($foreignIds), '?'));
        $stmt = $this->db->connect()->prepare("SELECT * FROM {$targetTable} WHERE id IN ($placeholders)");
        $stmt->execute(array_values($foreignIds));

        $relatedData = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $targetClass = $attr->targetEntity;
            $targetObjRef = new ReflectionClass($targetClass);
            $obj = $targetObjRef->newInstanceWithoutConstructor();
            $this->hydrator->hydrate($obj, $row);
            $relatedData[$row['id']] = $obj;
        }

        foreach ($entities as $entity) {
            $ref = new ReflectionClass($entity);
            $p = $ref->getProperty($attr->joinColumn);
            $fkValue = $p->getValue($entity);

            if (isset($relatedData[$fkValue])) {
                $prop->setValue($entity, $relatedData[$fkValue]);
            }
        }
    }
}
