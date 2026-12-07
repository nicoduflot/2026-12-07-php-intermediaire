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
        /* convertir le texte en minuscule */
        $text = strtolower($text);
        $text = preg_replace(
            /* remplacer les caractères spéciaux par des tirets */
            array('/&.*/', '/\W/'), '-',
            /* remplacer les caractères accentué par leur équivalent sans accent */
            preg_replace(
                '/&([A-Za-z]{1,2})(grave|acute|circ|cedil|uml|lig);/',
                '$1',
                htmlentities($text, ENT_QUOTES, 'UTF-8')
            )
        );
        /* transformer les tirets multiples par un seul tiret */
        $text = preg_replace('/-+/', '-', $text);
        return $text;
    }


}