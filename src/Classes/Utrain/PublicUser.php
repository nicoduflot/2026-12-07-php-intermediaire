<?php

namespace App\Utrain;

class PublicUser implements Utrain_Interface, Toto_Interface{
    protected string    $nomUtilisateur;
    protected string    $statut;
    protected float     $prixAbo;

    /**
     * @param string $nom
     * @param string $statut
     */
    public function __construct($nom, $statut = '')
    {
        $this->nomUtilisateur = $nom;
        $this->statut = $statut;
        $this->setPrixAbo();
    }

    /**
     * Get the value of nomUtilisateur
     */ 
    public function getNomUtilisateur()
    {
        return $this->nomUtilisateur;
    }

    /**
     * Get the value of prixAbo
     */ 
    public function getPrixAbo()
    {
        return $this->prixAbo;
    }

    /**
     * Set the value of prixAbo
     *
     * @return float
     */ 
    public function setPrixAbo()
    {
        if($this->statut === 'Pompier'){
            $this->prixAbo = self::PRIXABO / 2;
        }else{
            $this->prixAbo = self::PRIXABO;
        }
        return $this->prixAbo;
    }
}