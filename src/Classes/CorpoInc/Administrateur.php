<?php

namespace App\CorpoInc;

class Administrateur extends Editeur{
    protected string $statut = 'admin';

    /**
     * @return array
     */
    public function getPermissions() : array
    {
        $droits = parent::getPermissions();
        array_push($droits, 'gestion_utilisateurs', 'administration_site');
        return $droits;
    }
    /*  Méthode(s) propre(s) à l'administrateur */
    /**
     * @return string
     */
    public function gestionUtilisateur() : string {
        return 'Gestion des utilisateurs<br />';
    }
    /**
     * @return string
     */
    public function adminSite() : string {
        return 'Administration du site<br />';
    }
}