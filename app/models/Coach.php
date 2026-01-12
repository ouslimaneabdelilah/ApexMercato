<?php

namespace App\Models;

use App\Core\Database\Attributes\Column;
use App\Core\Database\Attributes\OneToMany;
use App\Core\Database\Attributes\ManyToOne;

class Coach extends Personne
{
    #[Column(name: 'styleCoach', length: 50)]
    private ?string $styleCoach = "";
    #[Column(name: 'anneeExperience', type: 'DATETIME')]
    private ?int $anneeExperience =null;

    #[ManyToOne(targetEntity: Equipe::class, joinColumn: 'equipe_id')]
    private ?Equipe $equipe = null;

    #[OneToMany(targetEntity: Contrat::class, mappedBy: 'coach_id')]
    private array $contracts = [];

    public function __construct(?string $name="", ?string $email="", ?string $nationalite="", ?string $styleCoach=null, int $anneeExperience = 0)
    {
        parent::__construct($name, $email, $nationalite);
        $this->styleCoach = $styleCoach;
        $this->anneeExperience = $anneeExperience;
    }

    public function getEquipe(): ?Equipe
    {
        return $this->equipe;
    }

    public function setEquipe(?Equipe $equipe): void
    {
        $this->equipe = $equipe;
    }

    public function getStyleCoach(): string
    {
        return $this->styleCoach;
    }
    public function setStyleCoach(string $style): void
    {
        $this->styleCoach = $style;
    }

    public function getAnneeExperience(): int
    {
        return $this->anneeExperience;
    }
    public function setAnneeExperience(int $exp): void
    {
        $this->anneeExperience = $exp;
    }

    public function addContrat(Contrat $contrat): void
    {
        $this->contracts[] = $contrat;
    }

    public function getContrats(): array
    {
        return $this->contracts;
    }

    public function getAnnualCost(): float
    {
        $total = 0;
        foreach ($this->contracts as $contrat) {
            $total += $contrat->getMontant();
        }
        return $total;
    }
}
