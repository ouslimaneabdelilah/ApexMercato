<?php
namespace App\Models;

use App\Core\Database\Attributes\Column;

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

    public function __construct(int $equipeDepart, int $equipeArrivee, float $montant, string $dateTransfert, ?int $joueurId = null, ?int $coachId = null)
    {
        $this->equipeDepart = $equipeDepart;
        $this->equipeArrivee = $equipeArrivee;
        $this->montant = $montant;
        $this->dateTransfert = $dateTransfert;
        $this->joueurId = $joueurId;
        $this->coachId = $coachId;
    }

    
    public function getMontant(): float { return $this->montant; }
    public function getDateTransfert(): string { return $this->dateTransfert; }
}
