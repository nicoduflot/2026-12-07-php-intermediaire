<?php

namespace JDR;

abstract class Perso{
    protected string $nom;
    /**
     * @param string $nom
     */
    public function __construct($nom)
    {
        $this->nom = $nom;
    }

    /**
     * Get the value of nom
     */ 
    public function getNom()
    {
        return $this->nom;
    }

    /**
     * Set the value of nom
     * 
     * @param string $nom
     * @return  self
     */ 
    public function setNom($nom)
    {
        $this->nom = $nom;
        return $this;
    }

    /* Méthode(s) utilisée(s) par toutes les classes filles */
    /**
     * @param object $cible
     * @return string
     */
    public function taper(Perso $cible) : string {
        return $this->nom.' tape '.$cible->getNom().'<br />';
    }

    /* Méthode abstraite : sera utilisée par toutes les classes filles, MAIS doit être implémentées dans TOUTES les classes filles */
    /* On ne fait que déclarer la méthode abstraite dans la classe mère */
    abstract function multi(Perso $cible);

}