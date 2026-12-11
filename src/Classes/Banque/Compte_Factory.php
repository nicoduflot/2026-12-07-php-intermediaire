<?php

namespace App\Banque;

use App\Banque\CompteCheque;
use App\Banque\CompteInteret;
use Exception;

class Compte_Factory{
    public static function creerCompte($typeCompte, $compte){
        switch($typeCompte){
            case 'CompteCheque':
                return new CompteCheque(
                    $compte['nom'],
                    $compte['prenom'],
                    $compte['numcompte'],
                    $compte['numagence'],
                    $compte['rib'],
                    $compte['iban'],
                    $compte['cardnumber'],
                    $compte['codepin'],
                    $compte['solde'],
                    $compte['decouvert'],
                    $compte['devise']
                );
            case 'CompteInteret':
                return new CompteInteret(
                    $compte['nom'],
                    $compte['prenom'],
                    $compte['numcompte'],
                    $compte['numagence'],
                    $compte['rib'],
                    $compte['iban'],
                    $compte['solde'],
                    $compte['taux'],
                    $compte['decouvert'],
                    $compte['devise']
                );
            default:
                throw new Exception('Type de compte inexistant');
        }
    }
}