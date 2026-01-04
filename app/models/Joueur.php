<?php

namespace App\Models;

use App\Models\Personne;
use App\Core\Database\Attributes\Column;
use App\Core\Database\Attributes\ManyToOne;

class Joueur extends Personne
{
    #[Column(name: 'role', length: 100)]
    private string $role;

    #[ManyToOne(targetEntity: Equipe::class, joinColumn: 'equipe_id')]
    #[Column(name: 'equipe_id', type: 'INT', nullable: true)]
    private ?int $equipeId;

    private Contrat $contrat;

    public function __construct(string $name, string $email, string $nationalite, string $role, Contrat $contrat)
    {
        parent::__construct($name, $email, $nationalite);
        $this->role = $role;
        $this->contrat = $contrat;
    }

    public function getRole(): string
    {
        return $this->role;
    }
    public function setRole(string $role): void
    {
        $this->role = $role;
    }
    public function getContrat(): Contrat
    {
        return $this->contrat;
    }
    public function setContrat(Contrat $contrat): void
    {
        $this->contrat = $contrat;
    }
    public function getEquipeId(): ?int
    {
        return $this->equipeId;
    }
    public function setEquipeId(?int $id): void
    {
        $this->equipeId = $id;
    }

    public function getAnnualCost(): float
    {
        return $this->contrat->getSalaire() * 12;
    }
}
