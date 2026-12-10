<?php

namespace App\CorpoInc;

abstract class Utilisateur{
    protected string $login;
    protected string $motdepasse;
    protected string $statut;
    /**
     * @param string $login
     * @param string $motdepasse
     */
    public function __construct($login, $motdepasse)
    {
        $this->login = $login;
        $this->motdepasse = password_hash($motdepasse, PASSWORD_DEFAULT);
    }

    /**
     * Get the value of login
     */ 
    public function getLogin()
    {
        return $this->login;
    }

    /**
     * Get the value of statut
     */ 
    public function getStatut()
    {
        return $this->statut;
    }

    /**
     * @param string $motdepasse
     * @return bool
     */
    public function verifierMotDePasse($motdepasse) : bool {
        return password_verify($motdepasse, $this->motdepasse);
    }

    /* Méthode(s) propre(s) à tous les utilisateurs */
    /* Méthode abstraite propre à chaque type d'utilisateur */
    abstract public function getPermissions();

    /**
     * @return string
     */
    public function read() : string {
        return 'Lecture des données publiques du site<br />';
    }
    
    /**
     * @return string
     */
    public function profile() : string {
        return 'Accès et modification des données de son profil public et privé<br />';
    }
}