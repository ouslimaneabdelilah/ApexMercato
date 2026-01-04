<?php
namespace App\Core\Orm\QueryBuilder;

class QueryBuilder {
    public function buildInsert(string $table, array $data): array {
        $columns = implode(", ", array_keys($data));
        $placeholders = implode(", ", array_fill(0, count($data), "?"));
        return [
            "INSERT INTO {$table} ({$columns}) VALUES ({$placeholders})",
            array_values($data)
        ];
    }

    public function buildUpdate(string $table, array $data, int $id): array {
        $fields = implode(" = ?, ", array_keys($data)) . " = ?";
        $values = array_values($data);
        $values[] = $id;
        return [
            "UPDATE {$table} SET {$fields} WHERE id = ?",
            $values
        ];
    }
}