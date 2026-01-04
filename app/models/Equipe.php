<?php
namespace App\Models;

use App\Core\Database\Attributes\Column;
use App\Core\Database\Attributes\OneToMany;

class Equipe {
    #[Column(name: 'id', type: 'INT')]
    private int $id;

    #[Column(name: 'name', length: 255)]
    private string $name;

    #[Column(name: 'budget', type: 'INT')]
    private int $budget;

    #[OneToMany(targetEntity: Joueur::class, mappedBy: 'equipe_id')]
    private array $joueurs = [];

    public function __construct(string $name, int $budget) {
        $this->name = $name;
        $this->budget = $budget;
    }

    public function getName(): string { return $this->name; }
    public function setName(string $name): void { $this->name = $name; }
    public function getBudget(): int { return $this->budget; }
    public function setBudget(int $budget): void { $this->budget = $budget; }
    public function getJoueurs(): array { return $this->joueurs; }
    
    public function addJoueur(Joueur $joueur): void {
        $this->joueurs[] = $joueur;
    }
}