<?php

namespace App\Models;

use App\Core\Database\Attributes\Column;
use App\Core\Database\Attributes\OneToMany;

class Equipe
{
    #[Column(name: 'id', type: 'INT')]
    private ?int $id = null;

    #[Column(name: 'name', length: 100)]
    private string $name = '';

    #[Column(name: 'budget', type: 'FLOAT')]
    private float $budget = 0;

    #[Column(name: 'manager', length: 255)]
    private string $manager = '';

    #[OneToMany(targetEntity: Joueur::class, mappedBy: 'equipe_id')]
    private array $joueurs = [];

    #[OneToMany(targetEntity: Coach::class, mappedBy: 'equipe_id')]
    private array $coachs = [];

    public function __construct(string $name = '', float $budget = 0, string $manager = '')
    {
        $this->name = $name;
        $this->budget = $budget;
        $this->manager = $manager;
    }

    public function getId(): ?int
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

    public function getBudget(): float
    {
        return $this->budget;
    }
    public function setBudget(float $budget): void
    {
        $this->budget = $budget;
    }

    public function getManager(): string
    {
        return $this->manager;
    }
    public function setManager(string $manager): void
    {
        $this->manager = $manager;
    }

    public function getJoueurs(): array
    {
        return $this->joueurs;
    }
    public function addJoueur(Joueur $joueur): void
    {
        $this->joueurs[] = $joueur;
    }

    public function getCoachs(): array
    {
        return $this->coachs;
    }
    public function addCoach(Coach $coach): void
    {
        $this->coachs[] = $coach;
    }
}
