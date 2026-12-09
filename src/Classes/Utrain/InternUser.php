<?php

namespace App\Utrain;

class InternUser implements Utrain_Interface{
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
        if($this->statut === 'Cadre'){
            $this->prixAbo = self::PRIXABO / 3;
        }else{
            $this->prixAbo = self::PRIXABO / 5;
        }
        return $this->prixAbo;
    }

    /**
     * @return string
     */
    public function getFastWifi() : string {
        return 'L\'utilisateur bénéficie d\'un wifi rapide et sans pub!';
    }

}