<?php

namespace App\Banque;

use Utils\Tools;

class Compte{
    protected string    $nom;
    protected string    $prenom;
    protected string    $numcompte;
    protected string    $numagence;
    protected string    $rib;
    protected string    $iban;
    protected float     $solde;
    protected float     $decouvert;
    protected string    $devise;
    protected           $id;
    protected array     $params;

    /* création du constructeur : ce qui permet de créer un objet, une instance de la classe */
    /**
     * @param string $nom - nom du détenteur
     * @param string $prenom - prénom du détenteur
     * @param string $numcompte - numéro de compte
     * @param string $numagence - numéro d'agence
     * @param string $rib
     * @param string $iban
     * @param float $solde - Argent du compte
     * @param float $decouvert - Autorisation de découvert (nombre positif)
     * @param string $devise
     */
    public function __construct(
        $nom,
        $prenom,
        $numcompte,
        $numagence,
        $rib,
        $iban,
        $solde = 0,
        $decouvert = 0,
        $devise = '€'
    )
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->numcompte = $numcompte;
        $this->numagence = $numagence;
        $this->rib = $rib;
        $this->iban = $iban;
        $this->solde = $solde;
        $this->decouvert = $decouvert;
        $this->devise = $devise;
        $this->id = null;
        $this->params = [];
    }

    /* php getters (assesseurs) et setters (mutateurs) */

    /**
     * Get the value of id
     */ 
    public function getId()
    {
        return $this->id;
    }

    /**
     * Set the value of id
     * @param int $id
     * @return  self
     */ 
    public function setId($id)
    {
        $this->id = $id;

        return $this;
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
     * @return  self
     */ 
    public function setNom($nom)
    {
        $this->nom = $nom;

        return $this;
    }

    /**
     * Get the value of prenom
     */ 
    public function getPrenom()
    {
        return $this->prenom;
    }

    /**
     * Set the value of prenom
     *
     * @return  self
     */ 
    public function setPrenom($prenom)
    {
        $this->prenom = $prenom;

        return $this;
    }

    /**
     * Get the value of numcompte
     */ 
    public function getNumcompte()
    {
        return $this->numcompte;
    }

    /**
     * Set the value of numcompte
     *
     * @return  self
     */ 
    public function setNumcompte($numcompte)
    {
        $this->numcompte = $numcompte;

        return $this;
    }

    /**
     * Get the value of numagence
     */ 
    public function getNumagence()
    {
        return $this->numagence;
    }

    /**
     * Set the value of numagence
     *
     * @return  self
     */ 
    public function setNumagence($numagence)
    {
        $this->numagence = $numagence;

        return $this;
    }

    /**
     * Get the value of rib
     */ 
    public function getRib()
    {
        return $this->rib;
    }

    /**
     * Set the value of rib
     *
     * @return  self
     */ 
    public function setRib($rib)
    {
        $this->rib = $rib;

        return $this;
    }

    /**
     * Get the value of iban
     */ 
    public function getIban()
    {
        return $this->iban;
    }

    /**
     * Set the value of iban
     *
     * @return  self
     */ 
    public function setIban($iban)
    {
        $this->iban = $iban;

        return $this;
    }

    /**
     * Get the value of solde
     */ 
    public function getSolde()
    {
        return $this->solde;
    }

    /**
     * Set the value of solde
     *
     * @return  self
     */ 
    public function setSolde($solde)
    {
        $this->solde = $solde;

        return $this;
    }

    /**
     * Get the value of decouvert
     */ 
    public function getDecouvert()
    {
        return $this->decouvert;
    }

    /**
     * Set the value of decouvert
     *
     * @return  self
     */ 
    public function setDecouvert($decouvert)
    {
        $this->decouvert = $decouvert;

        return $this;
    }

    /**
     * Get the value of devise
     */ 
    public function getDevise()
    {
        return $this->devise;
    }

    /**
     * Set the value of devise
     *
     * @return  self
     */ 
    public function setDevise(string $devise): object
    {
        $this->devise = $devise;

        return $this;
    }

    /* méthodes de l'objet */

    /* méthode(s) statiques */
    public static function welcomeUser() : string {
        return '<h2>Bienvenue chez CorpoInc !</h2>';
    }

    /* méthodes publiques */

    public function modifierSolde(float $montant) : object {
        $this->solde = $this->solde + $montant;
        return $this;
    }

    public function virement(float $montant, Compte $compteDestinataire) : bool {
        /* vérifier si le montant est un nombre et qu'il est supérieur à 0 */
        if( !is_float($montant) && !is_int($montant) || $montant <= 0 ){
            echo '
            <p>
                Le montant doit être un nombre strictement supérieur à 0.<br />
                Virement vers le compte n° ' . $compteDestinataire->getNumcompte() . ' impossible
            </p>
            ';
            return false;
        }
        /* vérifier si le compte a un crédit suffisant pour effectuer le virement */
        if( $this->getSolde() - $montant < ( -$this->getDecouvert() ) ){
            echo '
            <p>
                Le crédit restant dépasse votre autorisation de découvert initialement de '.$this->getDecouvert().$this->getDevise().'.<br />
                Virement vers le compte n° ' . $compteDestinataire->getNumcompte() . ' impossible
            </p>
            ';
            return false;
        }

        $this->modifierSolde(-$montant);
        $compteDestinataire->modifierSolde($montant);
        echo '
        <p>
            Le compte n° '. $compteDestinataire->getNumcompte() .' a été crédité de ' . $montant . $compteDestinataire->getDevise() . '
        </p>
        ';
        return true;
    }
    /**
     * @return string
     */
    public function typeCompte() : string {
        $className = get_class($this);
        $className = str_replace(__NAMESPACE__.'\\', '', $className);
        return $className;
    }

    /* renvoi les informations du compte */
    /**
     * @return string
     */
    public function infosCompte() : string {
        $ficheCompte = '';
        $etatSolde = ($this->solde < 0)? 'débiteur':'créditeur' ;
        $ficheCompte ='
            <div class="my-2"><b>Type : </b>'.$this->typeCompte().'</div>
            <div class="my-2"><b>Client : </b>'.$this->nom.' '.$this->prenom.'</div>
            <div class="my-2"><b>N° Compte : </b>'.$this->numcompte.'</div>
            <div class="my-2"><b>N° Agence : </b>'.$this->numagence.'</div>
            <div class="my-2"><b>Rib : </b>'.$this->rib.'</div>
            <div class="my-2"><b>Iban :</b>'.$this->iban.'</div>
            <div class="my-2"><b>Compte '.$etatSolde.': </b>'.$this->solde.$this->devise.'</div>
        ';
        return $ficheCompte;
    }

    /* méthodes pour enregistrement en BDD */
    public function getparams() : array {
        $this->params = [
            'typecompte' => $this->typeCompte(),
            'nom' =>$this->nom,
            'prenom' =>$this->prenom,
            'numcompte' =>$this->numcompte,
            'numagence' =>$this->numagence,
            'rib' =>$this->rib,
            'iban' =>$this->iban,
            'solde' =>$this->solde,
            'decouvert' =>$this->decouvert,
            'devise' =>$this->devise
        ];
        return $this->params;
    }

    public function insertCompte() : int {
        $sql = '
            INSERT INTO `compte` (
                `typecompte`,
                `nom`,
                `prenom`,
                `numcompte`,
                `numagence`,
                `rib`,
                `iban`,
                `solde`,
                `decouvert`,
                `devise`
            ) VALUES (
                :typecompte,
                :nom,
                :prenom,
                :numcompte,
                :numagence,
                :rib,
                :iban,
                :solde,
                :decouvert,
                :devise
            );
        ';
        $this->id = Tools::insertBDD($sql, $this->getparams());
        return $this->id;
    }

    public function updateCompte() : bool {
        $this->params['id'] = $this->id;
        $sql = '
            UPDATE `compte` 
            SET 
                `typecompte` = :typecompte,
                `nom` = :nom,
                `prenom` = :prenom,
                `numcompte` = :numcompte,
                `numagence` = :numagence,
                `rib` = :rib,
                `iban` = :iban,
                `solde` = :solde,
                `decouvert` = :decouvert,
                `devise` = :devise
            WHERE 
                `ID` = :id
        ';
        Tools::queryBDD($sql, $this->params);
        return true;
    }

    public function deleteCompte(): bool{
        $sql = '
            DELETE FROM `compte` 
            WHERE `id` = :id;
        ';
        Tools::queryBDD($sql, ['id' => $this->id]);
        return true;
    }
}