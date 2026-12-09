<?php

namespace JDR;

class Guerrier extends Perso{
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
        return $this->nom.' se met en colère (berserk) et tape super fort '.$cible->getNom(). ' il fera le double de dégâts.<br />';
    }

}