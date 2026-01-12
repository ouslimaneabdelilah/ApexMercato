<?php

namespace App\Core\Helpers;

use App\Models\Transfert;
use App\Models\Equipe;
use App\Repositories\EquipeRepository;

class LogFormatter
{
    public static function format(Transfert $transfert, Equipe $source, Equipe $dest): string
    {
         $entityName = "Unknown";
         $type = "ENTITY";
         
         if ($transfert->getJoueur()) {
             $type = "PLAYER";
             $entityName = $transfert->getJoueur()->getName();
         } elseif ($transfert->getCoach()) {
             $type = "COACH";
             $entityName = $transfert->getCoach()->getName();
         } elseif ($transfert->getJoueurId()) {
             $type = "PLAYER";
             $entityName = "Player #" . $transfert->getJoueurId();
         } elseif ($transfert->getCoachId()) {
             $type = "COACH";
             $entityName = "Coach #" . $transfert->getCoachId();
         }

         return sprintf(
             "[%s] %s TRANSFER: %s moved from %s to %s for %.2f M$",
             $transfert->getDateTransfert(),
             $type,
             $entityName,
             $source->getName(),
             $dest->getName(),
             $transfert->getMontant()
         );
    }
}
