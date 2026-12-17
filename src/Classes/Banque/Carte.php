<?php

namespace App\Banque;

use Utils\Tools;

class Carte{
    private string $numcarte;
    private string $codepin;

    /**
     * Constructor
     * @param string $numcarte - numéro de la carte
     * @param string $codepin - code secret
     */
    public function __construct($numcarte, $codepin)
    {
        $this->numcarte = $numcarte;
        $this->codepin = $codepin;
    }

    /**
     * Get the value of numcarte
     */ 
    public function getNumcarte()
    {
        return $this->numcarte;
    }

    /**
     * Set the value of numcarte
     *
     * @return  self
     */ 
    public function setNumcarte(string $numcarte)
    {
        $this->numcarte = $numcarte;

        return $this;
    }

    /**
     * Get the value of codepin
     */ 
    public function getCodepin()
    {
        return $this->codepin;
    }

    /**
     * Set the value of codepin
     *
     * @return  self
     */ 
    public function setCodepin(string $codepin)
    {
        $this->codepin = $codepin;

        return $this;
    }

    /* Méthode d'insertion de carte en BDD */
    public function insertCard() : int {
        $sql = 'INSERT INTO `carte` ( `cardnumber`, `codepin` ) VALUE (:cardnumber, :codepin); ';
        $params = [ 'cardnumber' => $this->numcarte, 'codepin' => $this->codepin ];
        return Tools::insertBDD($sql, $params);
    }

    /**
     * @param int $id
     * @return bool
     */
    public function deleteCarte($id) {
        $sql = 'DELETE FROM `carte` WHERE `id` = :id;';
        Tools::queryBDD($sql, ['id' => $id]);
        return true;
    }

}