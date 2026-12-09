<?php

namespace App\Banque;

use App\Banque\Carte;

class CompteCheque extends Compte{
    /* Attribut(d) propre(s) à CompteCheque */
    private object $carte;
    /**
     * @param string $nom - nom du détenteur
     * @param string $prenom - prénom du détenteur
     * @param string $numcompte - numéro de compte
     * @param string $numagence - numéro d'agence
     * @param string $rib
     * @param string $iban
     * @param string $numcarte
     * @param string $codepin
     * @param float $solde - Argent du compte
     * @param float $decouvert - Autorisation de découvert (nombre positif)
     * @param string $devise
     */
    public function __construct($nom, $prenom, $numcompte, $numagence, $rib, $iban, $numcarte, $codepin, $solde = 0, $decouvert = 0, $devise = '€')
    {
        parent::__construct($nom, $prenom, $numcompte, $numagence, $rib, $iban, $solde, $decouvert, $devise);
        $this->carte = new Carte($numcarte, $codepin);
    }

    /**
     * Get the value of carte
     */ 
    public function getCarte()
    {
        return $this->carte;
    }

    /* Méthode(s) propre(s) à Carte */
    public static function generatePin() : string {
        $pin = '' . rand(0, 9). rand(0, 9). rand(0, 9). rand(0, 9);
        return $pin;
    }

    public static function generateCardNumber() : string {
        $numcarte = self::generatePin(). ' '.self::generatePin(). ' '.self::generatePin(). ' '.self::generatePin();
        return $numcarte;
    }

    /* Surcharge de méthode de la classe mère */
    /* renvoi les informations du compte */
    /**
     * @return string
     */
    public function infosCompte() : string {
        $ficheCompte = parent::infosCompte();
        $ficheCompte .= '<div class="my-2"><b>Carte : </b>'.$this->getCarte()->getNumCarte().'</div>';
        return $ficheCompte;
    }

}