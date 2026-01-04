<?php
namespace App\Models;

use App\Core\Database\Attributes\Column;

class Transfert {
    #[Column(name: 'id', type: 'INT')]
    private int $id;

    #[Column(name: 'equipe_a', type: 'INT')]
    private int $equipeA;

    #[Column(name: 'equipe_b', type: 'INT')]
    private int $equipeB;

    public function __construct(int $equipeA, int $equipeB) {
        $this->equipeA = $equipeA;
        $this->equipeB = $equipeB;
    }

    public function getId(): int { return $this->id; }
}