<?php
namespace App\Core\Database\Attributes;
use Attribute;
#[Attribute(Attribute::TARGET_PROPERTY)]
class ManyToOne {
    public function __construct(
        public string $targetEntity,
        public string $joinColumn = 'id'
    ) {}
}

