<?php

namespace App\CorpoInc;

class UtilisateurStandard extends Utilisateur{
    protected string $statut = 'utilisateur';

    /**
     * @return array
     */
    public function getPermissions() : array
    {
        return ['lecture', 'modification_profil'];
    }
}