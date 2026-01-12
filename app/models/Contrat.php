<?php

namespace App\Models;

use App\Core\Database\Attributes\Column;
use App\Core\Database\Attributes\ManyToOne;

class Contrat
{
    #[Column(name: 'id', type: 'INT')]
    private ?int $id = null;

    #[Column(name: 'date_debut', type: 'DATETIME')]
    private ?string $dateDebut = null;

    #[Column(name: 'date_end', type: 'DATETIME')]
    private ?string $dateEnd = null;

    #[Column(name: 'montant', type: 'FLOAT')]
    private ?float $montant = 0;

    #[Column(name: 'joueur_id', type: 'INT', nullable: true)]
    private ?int $joueurId = null;

    #[Column(name: 'coach_id', type: 'INT', nullable: true)]
    private ?int $coachId = null;

    #[ManyToOne(targetEntity: Joueur::class, joinColumn: 'joueurId')]
    private ?Joueur $joueur = null;

    #[ManyToOne(targetEntity: Coach::class, joinColumn: 'coachId')]
    private ?Coach $coach = null;

    public function __construct(?float $montant = 0, ?string $dateDebut = null, ?string $dateEnd = null)
    {
        $this->montant = $montant;
        $this->dateDebut = $dateDebut;
        $this->dateEnd = $dateEnd;
    }
    public function getId(): ?int
    {
        return $this->id;
    }
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getMontant(): float
    {
        return $this->montant;
    }
    public function setMontant(float $montant): void
    {
        $this->montant = $montant;
    }

    public function getDateDebut(): ?string
    {
        return $this->dateDebut;
    }

    public function setDateDebut(?string $dateDebut): void
    {
        $this->dateDebut = $dateDebut;
    }

    public function getDateEnd(): ?string
    {
        return $this->dateEnd;
    }

    public function setDateEnd(?string $dateEnd): void
    {
        $this->dateEnd = $dateEnd;
    }


    public function getJoueurId(): ?int
    {
        return $this->joueurId;
    }

    public function setJoueurId(?int $id): void
    {
        $this->joueurId = $id;
    }

    public function getCoachId(): ?int
    {
        return $this->coachId;
    }

    public function setCoachId(?int $id): void
    {
        $this->coachId = $id;
    }

    public function getJoueur(): ?Joueur
    {
        return $this->joueur;
    }
    public function setJoueur(?Joueur $joueur): void
    {
        $this->joueur = $joueur;
        $this->joueurId = $joueur?->getId();
    }

    public function getCoach(): ?Coach
    {
        return $this->coach;
    }
    public function setCoach(?Coach $coach): void
    {
        $this->coach = $coach;
        $this->coachId = $coach?->getId();
    }
}
