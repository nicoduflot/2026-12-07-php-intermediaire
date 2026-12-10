<?php

/*
La factory permettre de créer des objets complexe et qui seront utilisés par le systèmes à partir d'objets généralement non instanciés tous seuls
*/

/* Selon des sparamètre, un utilisateur final d'un système sera créé selon sont type (admin, éditeur, etc.) et la factory créera les objets requis et les assemblera en un objet finale qui sera la fusion des différents objets*/

/*
Classe utilisateur : classe mère qui définit les attributs et les méthodes de tous les urilisateurs
Classes : 
    utilisateur standard
    editeur
    administrateur

Classes filles de utilisateur avec leurs particularités
*/
namespace App\CorpoInc;

use InvalidArgumentException;

class UtilisateurFactory{
    /**
     * @param string $type
     * @param string $login
     * @param string $motdepasse
     * @return object
     */
    public static function creer($type, $login, $motdepasse) : object {
        switch(strtolower($type)){
            case 'standard':
                return new UtilisateurStandard($login, $motdepasse);
            case 'editeur':
                return new Editeur($login, $motdepasse);
            case 'administrateur':
                return new Administrateur($login, $motdepasse);
            default:
                throw new InvalidArgumentException('Type d\'utilisateur non reconnu : '.$type.'<br />');
        }
    }
}