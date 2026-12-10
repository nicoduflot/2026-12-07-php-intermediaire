<?php

namespace App\CorpoInc;

class Editeur extends UtilisateurStandard{
    protected string $statut = 'editeur';

    /**
     * @return array
     */
    public function getPermissions() : array
    {
        $droits = parent::getPermissions();
        array_push($droits, 'ecriture', 'modification_contenu', 'publication');
        return $droits;
    }

    /*  Méthode(s) propre(s) à l'éditeur */
    /**
     * @return string
     */
    public function write() : string {
        return 'Écriture des données<br />';
    }
    
    /**
     * @return string
     */
    public function update() : string {
        return 'Mise à jour des données<br />';
    }
    
    /**
     * @return string
     */
    public function publish() : string {
        return 'Publication des données<br />';
    }

}