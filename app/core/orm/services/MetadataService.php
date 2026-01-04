<?php
namespace App\Core\Orm\Services;

use App\Core\Database\Attributes\Column;
use App\Core\Database\Attributes\Table;

class MetadataService {
    public function getTableName(string|object $entity): string {
        $reflection = new \ReflectionClass($entity);
        $attr = $reflection->getAttributes(Table::class)[0] ?? null;
        return $attr ? $attr->newInstance()->name : strtolower($reflection->getShortName()) . "s";
    }

    public function getMapping(object $entity): array {
        $reflection = new \ReflectionClass($entity);
        $mapping = [];
        foreach ($reflection->getProperties() as $prop) {
            $attr = $prop->getAttributes(Column::class)[0] ?? null;
            if ($attr) {
                $mapping[$attr->newInstance()->name] = $prop->getValue($entity);
            }
        }
        return $mapping;
    }
}