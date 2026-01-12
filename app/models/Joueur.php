<?php

namespace App\Models;

use App\Core\Database\Attributes\Column;
use App\Core\Database\Attributes\ManyToOne;
use App\Core\Database\Attributes\OneToMany;

class Joueur extends Personne
{
    #[Column(name: 'role', length: 50)]
    private string $role = '';

    #[Column(name: 'pseudo', length: 50)]
    private string $pseudo = '';

    #[Column(name: 'valeur_marchande', type: 'FLOAT')]
    private float $valeurMarchande = 0;

    #[Column(name: 'equipe_id', type: 'INT')]
    private ?int $equipe_id = null;

    #[ManyToOne(targetEntity: Equipe::class, joinColumn: 'equipe_id')]
    private ?Equipe $equipe = null;

    #[OneToMany(targetEntity: Contrat::class, mappedBy: 'joueur_id')]
    private array $contracts = [];

    public function __construct(
        string $name = '',
        string $email = '',
        string $nationalite = '',
        string $role = '',
        string $pseudo = '',
        float $valeurMarchande = 0
    ) {
        parent::__construct($name, $email, $nationalite);
        $this->role = $role;
        $this->pseudo = $pseudo;
        $this->valeurMarchande = $valeurMarchande;
    }

    public function getRole(): string
    {
        return $this->role;
    }
    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    public function getPseudo(): string
    {
        return $this->pseudo;
    }
    public function setPseudo(string $pseudo): void
    {
        $this->pseudo = $pseudo;
    }

    public function getValeurMarchande(): float
    {
        return $this->valeurMarchande;
    }
    public function setValeurMarchande(float $val): void
    {
        $this->valeurMarchande = $val;
    }

    public function getEquipeId(): ?int
    {
        return $this->equipe_id;
    }
    public function setEquipeId(?int $id): void
    {
        $this->equipe_id = $id;
    }

    public function getEquipe(): ?Equipe
    {
        return $this->equipe;
    }
    public function setEquipe(?Equipe $equipe): void
    {
        $this->equipe = $equipe;
    }

    public function addContrat(Contrat $contrat): void
    {
        $this->contracts[] = $contrat;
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
