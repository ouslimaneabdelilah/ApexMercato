<?php
namespace App\Core\Database\Attributes;

#[\Attribute(\Attribute::TARGET_PROPERTY)]
class Column {
    public function __construct(
        public string $name,
        public string $type = 'VARCHAR',
        public int $length = 255,
        public bool $nullable = false,
        public bool $fer = false
    ) {}
}