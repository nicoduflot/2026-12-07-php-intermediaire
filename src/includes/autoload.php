<?php
/* pour réaliser un autoload, il faut créer un mapping des classes et de leur namespace */
/*const ALIASES = [
    'App'           => 'Classes',
    'App\\Banque'   => 'Classes\\Banque',
    'App\\Utrain'   => 'Classes\\Utrain',
    'App\\CorpoInc'   => 'Classes\\CorpoInc',
    'App\\Parser'   => 'Classes\\Parser',
    'Utils'         => 'Utils',
    'JDR'           => 'Classes\\Aventure'
];*/

/*
spl_autoload_register regarde chaque use appelé sur le script
pour chaque use de la page, il alimente la variable $use
à partir de cette variable, on compare le namespace avec les alias de namespaces enregistrés dans la constante ALIASES
on est capable ensuite de faire un require_once de chacune des classe selon un chemin physique qui fonctionne
*/

/* On va implémenter l'interface Config_Interface pour récupérer les constante utilisées dans l'autoload */

require_once './src/Utils/Config_interface.php';
use Utils\Config_interface as CFI;

spl_autoload_register(function($use){
    $namespaceparts = explode('\\', $use);
    
    $namespace = '';
    for($i = 0; $i < count($namespaceparts) - 1; $i = $i + 1){
        if($i === 0){
            $namespace = $namespace.$namespaceparts[$i];
        }else{
            $namespace = $namespace.'\\'.$namespaceparts[$i];
        }
    }

    $classname = $namespaceparts[count($namespaceparts)-1];
    $pathalias = '';
    if(array_key_exists($namespace, CFI::AUTOLOAD_ALIASES)){
        $pathalias = CFI::AUTOLOAD_ALIASES[$namespace];
    }

    $paths = [
        join(DIRECTORY_SEPARATOR, [__DIR__, $pathalias]),
        join(DIRECTORY_SEPARATOR, [dirname(__DIR__), $pathalias]),
        join(DIRECTORY_SEPARATOR, [__DIR__,'..', $pathalias])
    ];

    foreach($paths as $path){
        $file = join(DIRECTORY_SEPARATOR, [$path, $classname.'.php']);
        if(file_exists($file)){
            require_once($file);
            return $file;
        }
    }
    return false;
});