<?php

namespace App\Models;

use App\Models\Personne;

class Coach extends Personne
{
    private Contrat $contrat;

    public function __construct(string $name, string $email, string $nationalite, Contrat $contrat)
    {
        parent::__construct($name, $email, $nationalite);
        $this->contrat = $contrat;
    }
      public function getContrat(): Contrat
    {
        return $this->contrat;
    }
    public function setContrat(Contrat $contrat): void
    {
        $this->contrat = $contrat;
    }
    public function getAnnualCost(): float
    {
        return $this->contrat->getSalaire() * 12;
    }
}
