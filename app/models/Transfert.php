<?php

namespace App\Models;

use App\Core\Database\Attributes\Column;
use App\Core\Database\Attributes\ManyToOne;

class Transfert
{
    #[Column(name: 'id', type: 'INT')]
    private ?int $id = null;

    #[Column(name: 'equipe_a', type: 'INT')]
    private int $equipeDepart;

    #[Column(name: 'equipe_b', type: 'INT')]
    private int $equipeArrivee;

    #[Column(name: 'joueur_id', type: 'INT', nullable: true)]
    private ?int $joueurId = null;

    #[Column(name: 'coach_id', type: 'INT', nullable: true)]
    private ?int $coachId = null;

    #[Column(name: 'montant', type: 'FLOAT')]
    private float $montant;

    #[Column(name: 'date_transfert', type: 'DATETIME')]
    private string $dateTransfert;

    #[Column(name: 'status', length: 50)]
    private string $status = 'completed';

    #[ManyToOne(targetEntity: Equipe::class, joinColumn: 'equipeDepart')]
    private ?Equipe $sourceTeam = null;

    #[ManyToOne(targetEntity: Equipe::class, joinColumn: 'equipeArrivee')]
    private ?Equipe $destinationTeam = null;

    #[ManyToOne(targetEntity: Joueur::class, joinColumn: 'joueurId')]
    private ?Joueur $joueur = null;

    #[ManyToOne(targetEntity: Coach::class, joinColumn: 'coachId')]
    private ?Coach $coach = null;

    public function __construct(int $equipeDepart, int $equipeArrivee, float $montant, string $dateTransfert, ?int $joueurId = null, ?int $coachId = null)
    {
        $this->equipeDepart = $equipeDepart;
        $this->equipeArrivee = $equipeArrivee;
        $this->montant = $montant;
        $this->dateTransfert = $dateTransfert;
        $this->joueurId = $joueurId;
        $this->coachId = $coachId;
        $this->status = 'completed';
    }

    public function getId(): ?int
    {
        return $this->id;
    }
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getEquipeDepart(): int
    {
        return $this->equipeDepart;
    }
    public function setEquipeDepart(int $id): void
    {
        $this->equipeDepart = $id;
    }
    public function getEquipeA(): int
    {
        return $this->equipeDepart;
    }
    public function setEquipeA(int $id): void
    {
        $this->equipeDepart = $id;
    }

    public function getEquipeArrivee(): int
    {
        return $this->equipeArrivee;
    }
    public function setEquipeArrivee(int $id): void
    {
        $this->equipeArrivee = $id;
    }
    public function getEquipeB(): int
    {
        return $this->equipeArrivee;
    }
    public function setEquipeB(int $id): void
    {
        $this->equipeArrivee = $id;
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

    public function getSourceTeam(): ?Equipe
    {
        return $this->sourceTeam;
    }
    public function setSourceTeam(?Equipe $team): void
    {
        $this->sourceTeam = $team;
    }

    public function getDestinationTeam(): ?Equipe
    {
        return $this->destinationTeam;
    }
    public function setDestinationTeam(?Equipe $team): void
    {
        $this->destinationTeam = $team;
    }

    public function getJoueur(): ?Joueur
    {
        return $this->joueur;
    }
    public function setJoueur(?Joueur $joueur): void
    {
        $this->joueur = $joueur;
    }

    public function getCoach(): ?Coach
    {
        return $this->coach;
    }
    public function setCoach(?Coach $coach): void
    {
        $this->coach = $coach;
    }

    public function getMontant(): float
    {
        return $this->montant;
    }
    public function setMontant(float $montant): void
    {
        $this->montant = $montant;
    }

    public function getDateTransfert(): string
    {
        return $this->dateTransfert;
    }
    public function setDateTransfert(string $date): void
    {
        $this->dateTransfert = $date;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
    public function setStatus(?string $status): void
    {
        $this->status = $status ?? 'completed';
    }
}
