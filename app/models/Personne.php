<?php

namespace App\Models;

use App\Core\Database\Attributes\Column;

abstract class Personne
{
    #[Column(name: 'id', type: 'INT')]
    protected int $id;

    #[Column(name: 'name', length: 255,type:"VARCHAR")]
    protected string $name;

    #[Column(name: 'email', length: 255, type:"VARCHAR")]
    protected string $email;

    #[Column(name: 'nationalite', length: 100, type:"VARCHAR")]
    protected string $nationalite;

    public function __construct(string $name, string $email, string $nationalite)
    {
        $this->name = $name;
        $this->email = $email;
        $this->nationalite = $nationalite;
    }

    public function getId(): int
    {
        return $this->id;
    }
    public function setId(int $id): void
    {
        $this->id = $id;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function setName(string $name): void
    {
        $this->name = $name;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }
    public function getNationalite(): string
    {
        return $this->nationalite;
    }
    public function setNationalite(string $nat): void
    {
        $this->nationalite = $nat;
    }

    abstract public function getAnnualCost(): float;
}
