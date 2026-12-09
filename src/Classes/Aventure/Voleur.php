<?php

namespace JDR;

class Voleur extends Perso{
    /**
     * @param string $nom
     */
    public function __construct($nom)
    {
        parent::__construct($nom);
    }

    /**
     * @param object $cible
     * @return string
     */
    public function multi(Perso $cible) : string
    {
        return $this->nom.' se glisse derrière '.$cible->getNom(). ' et le poignarde occasionnant des dégâts supplémentaires.<br />';
    }
}