<?php

namespace Utils;

class Tools{
    /* attributs de la class statique */
    public const PI = 3.1415926535898;

    /* méthodes statiques de la classe */
    public static function circo(float $rayon) : float {
        return (2 * $rayon) * self::PI;
    }

    /* fonction slug : transformer un mot ou une phrase en nom de fichier correct */
    public static function makeSlug(string $text) : string {

        $text = str_replace('&', '-', $text);
        
        $text = htmlentities($text, ENT_QUOTES, 'UTF-8');

        $text = 
        preg_replace(
            /* remplacer les caractères accentué par leur équivalent sans accent */
            '/&([A-Za-z]{1,2})(grave|acute|circ|cedil|uml|lig);/',
            '$1', 
            $text                
        );

        /* convertir le texte en minuscule */
        $text = mb_strtolower($text, 'UTF-8');

        /* Remplace tout caractère non alphanumérique par un tiret */
        $text = preg_replace('/[^a-z0-9]+/', '-', $text);

        /* transformer les tirets multiples par un seul tiret */
        $text = preg_replace('/-+/', '-', $text);

        /* Retirer les tirets en début et fin de chaîne */
        $text = trim($text, '-');

        return $text;
    }


}