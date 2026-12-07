<?php

namespace Utils;

class Tools{
    /* attributs de la class statique */
    public const PI = 3.1415926535898;

    /* méthodes statiques de la classe */
    public static function circo(float $rayon) : float {
        return (2 * $rayon) * self::PI;
    }
}