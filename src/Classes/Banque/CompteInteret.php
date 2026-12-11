<?php

namespace App\Banque;

use Utils\Tools;

class CompteInteret extends Compte{
    /* Attribut(s) propre au compte intéret */
    private float $taux;
    /* constructeur de la classe enfant */
    /**
     * @param string $nom - nom du détenteur
     * @param string $prenom - prénom du détenteur
     * @param string $numcompte - numéro de compte
     * @param string $numagence - numéro d'agence
     * @param string $rib
     * @param string $iban
     * @param float $solde - Argent du compte
     * @param float $taux - taux d'intéret
     * @param float $decouvert - à 0 par de découvert
     * @param string $devise
     */
    public function __construct($nom, $prenom, $numcompte, $numagence, $rib, $iban, $solde = 0, $taux = 0.03, $decouvert = 0, $devise = '€')
    {
        parent::__construct($nom, $prenom, $numcompte, $numagence, $rib, $iban, $solde, $decouvert, $devise);
        $this->taux = $taux;
        $this->decouvert = 0;
    }

    /**
     * Get the value of taux
     */ 
    public function getTaux()
    {
        return $this->taux;
    }

    /**
     * Set the value of taux
     * @param float $taux
     * @return  self
     */ 
    public function setTaux($taux)
    {
        $this->taux = $taux;

        return $this;
    }

    /* Méthode(s) propre(s) aux CompteInteret */
    public function crediterInteret(){
        $message = '';
        if($this->solde > 0){
            $interets = $this->solde * $this->taux;
            $this->modifierSolde($interets);
            $message = 'Le compte à taux '.($this->taux*100).'% a été crédité de '.$interets.$this->devise.'<br />Solde créditeur de '.$this->solde.$this->devise.'.';
        }else{
            $message = 'Le compte à taux '.($this->taux*100).'% n\'a pas de crédit suffisant pour calculer les intérets.';
        }
        return $message;
    }

    /* Surcharge de méthode de la classe mère */
    /* renvoi les informations du compte */
    /**
     * @return string
     */
    public function infosCompte() : string {
        $ficheCompte = parent::infosCompte();
        $ficheCompte .= '<div class="my-2"><b>Taux d\'intéret : </b>'.($this->taux*100).'</div>';
        return $ficheCompte;
    }

    public function getparams() : array
    {
        $this->params = parent::getparams();
        
        return $this->params;
    }

    /* Méthode d'insertion */

    public function insertCompte() : int {
        $this->id = parent::insertCompte();
        $this->updateCompte();
        return $this->id;
    }

    /* Mise à jour compte avec le taux */

    public function updateCompte(): bool
    {
        parent::updateCompte();
        $sql = '
            UPDATE `compte` 
            SET 
                `taux` = :taux 
            WHERE 
                `ID` = :id
        ';
        Tools::queryBDD($sql, ['taux' => $this->taux, 'id' => $this->id ]);
        return true;
    }
}