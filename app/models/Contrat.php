<?php

namespace App\Models;

use App\Core\Database\Attributes\Column;

class Contrat
{
    #[Column(name: 'id', type: 'INT')]
    private int $id;

    #[Column(name: 'salaire', type: 'FLOAT')]
    private float $salaire;

    #[Column(name: 'date_debut', type: 'DATE')]
    private string $dateDebut;

    #[Column(name: 'p_id', type: 'INT')]
    private int $personneId;

    public function __construct(float $salaire, string $dateDebut, int $personneId)
    {
        $this->salaire = $salaire;
        $this->dateDebut = $dateDebut;
        $this->personneId = $personneId;
    }

    public function getSalaire(): float
    {
        return $this->salaire;
    }
    public function setSalaire(float $s): void
    {
        $this->salaire = $s;
    }
    public function getDateDebut(): string
    {
        return $this->dateDebut;
    }
    public function setPersonneId(int $id): void
    {
        $this->personneId = $id;
    }
}
