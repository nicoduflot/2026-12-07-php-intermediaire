<?php

namespace App\Banque;

use App\Banque\Carte;
use Utils\Tools;

class CompteCheque extends Compte
{
    /* Attribut(d) propre(s) à CompteCheque */
    private object  $carte;
    private int     $cardid;
    /**
     * @param string    $nom - nom du détenteur
     * @param string    $prenom - prénom du détenteur
     * @param string    $numcompte - numéro de compte
     * @param string    $numagence - numéro d'agence
     * @param string    $rib
     * @param string    $iban
     * @param string    $numcarte
     * @param string    $codepin
     * @param float     $solde - Argent du compte
     * @param float     $decouvert - Autorisation de découvert (nombre positif)
     * @param string    $devise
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

    /**
     * Set the value of cardid
     * @param int $cardid
     * @return  self
     */ 
    public function setCardid($cardid)
    {
        $this->cardid = $cardid;

        return $this;
    }

    /* Méthode(s) propre(s) à CompteCheque */
    public static function generatePin(): string
    {
        $pin = '' . rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9);
        return $pin;
    }

    public static function generateCardNumber(): string
    {
        $numcarte = self::generatePin() . ' ' . self::generatePin() . ' ' . self::generatePin() . ' ' . self::generatePin();
        return $numcarte;
    }

    /**
     * @param string $numcarte
     * @param string $codepin
     * @param float $montant
     * @param object $destinataire
     */
    public function payerParCarte($numcarte, $codepin, $montant, Compte $destinataire): string
    {
        $message = '';
        /* Vérifier la carte et le codepin */
        if ($this->carte->getNumCarte() === $numcarte && $this->carte->getCodePin() === $codepin) {
            if ($this->virement($montant, $destinataire)) {
                $etatSolde = ($this->solde < 0) ? 'débiteur' : 'créditeur';
                $message .= '
                    Un paiement de ' . $montant . $this->devise . ' avec la carte numéro ' . $this->carte->getNumCarte() . ' compte '. $this->getNumcompte(). ' a été effectué pour : ' . $destinataire->getNom() . ' ' . $destinataire->getPrenom() . ' compte : '. $destinataire->getNumCompte() .' .<br />
                    Compte '. $this->getNumcompte(). ' : ' . $etatSolde . ' : ' . $this->solde . $this->devise . '.
                ';
                return $message;
            }
            return $message;
        } else {
            $message .= '
                Une erreur est survenue lors de la tentative de paiement de ' . $montant . $this->devise . ' vers : ' . $destinataire->getNom() . ' ' . $destinataire->getPrenom();
            return $message;
        }
    }

    /* Surcharge de méthode de la classe mère */
    /* renvoi les informations du compte */
    /**
     * @return string
     */
    public function infosCompte(): string
    {
        $ficheCompte = parent::infosCompte();
        $ficheCompte .= '<div class="my-2"><b>Carte : </b>' . $this->getCarte()->getNumCarte() . '</div>';
        return $ficheCompte;
    }

    /* Méthode d'insertion */

    public function insertCompte() : int {
        $this->cardid = $this->carte->insertCard();
        $this->id = parent::insertCompte();
        $sql = '
            UPDATE `compte` 
            SET 
                `cardid` = :cardid 
            WHERE 
                `ID` = :id
        ';
        Tools::queryBDD($sql, ['cardid' => $this->cardid, 'id' => $this->id ]);
        return $this->id;
    }

    public function deleteCompte(): bool{
        parent::deleteCompte();
        $this->carte->deleteCarte($this->cardid);
        return true;
    }
}
