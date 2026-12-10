<?php
namespace Utils;

interface Config_interface{
    /* attributs de la class statique */
    public const PI = 3.1415926535898;

    /* Mapping namespaces et classes pour l'autoload */
    const AUTOLOAD_ALIASES = [
        
    ];
    
    /* Constante de congfiguration de la BDD */
    public const DBHOST = '';
    public const DBNAME = '';
    public const DBUSER = '';
    public const DBPSWD = '';
}