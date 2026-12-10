<?php

namespace Utils;

use PDO;
use PDOException;

class Tools implements Config_interface{
    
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

    public static function dirMap(string $directory) : string {
        $map = '<ul>';
        $folder = opendir($directory);
        while($file = readdir($folder)){
            if($file !== '.' && $file !== '..'){
                if(filetype($directory.'/'.$file) === 'dir' ){
                    $map = $map . '<li>'.$file.'</li>';
                }else{
                    $map .= '<li><a href="'.$directory.'/'.$file.'" target="_blank">'.$file.'</a></li>';
                }
                if(filetype($directory.'/'.$file) === 'dir' ){
                    $map = $map . Tools::dirMap($directory.'/'.$file);
                }
            }
        }
        $map = $map . '</ul>';
        return $map;
    }

    public static function setBdd($dbHost = self::DBHOST, $dbName = self::DBNAME, $dbUser = self::DBUSER, $dbPswd = self::DBPSWD){
        try{
            /* 2026-12-07-php-intermediaire */
            $bdd = new PDO(
                "mysql:host=$dbHost;dbname=$dbName;charset=UTF8",
                $dbUser,
                $dbPswd
            );
            /*echo '<p>Connexion à la base de donnée réussie !</p>';*/
        }catch(PDOException $e){
            /*echo '
            <div class="alert alert-warning alert dissmissible fade show" role="alert">
                <p>Une exception a été lancée</p>
                <ul>
                    <li><b>Message</b> : '.$e->getMessage().'</li>
                    <li><b>Code</b> : '.$e->getCode().'</li>
                    <li><b>Fichier</b> : '.$e->getFile().'</li>
                    <li><b>Ligne</b> : '.$e->getLine().'</li>
                    <li><b>Trace</b> : '.$e->getTraceAsString().'</li>
                    <li><b>Précédent</b> : '.$e->getPrevious().'</li>
                </ul>
                <p>
                    <button type="button" class="btn btn-close" data-bs-dissmiss="alert" aria-label="Fermer"></button>
                </>
            </div>
            ';*/
            $bdd = false;
        }
        return $bdd;
    }

    /**
     * Permet toutes les requête en BDD mais ne récupère pas l'id du dernier élément enregistré
     * @param string $sql - requête SQL utilisée en Bindparam si besoin est.
     * @param array $params - tableau des paramètres liés si on utilise une requête préparée.
     * @return mixed
     */
    public static function queryBDD($sql, $params =  []) : mixed {
        $bdd = self::setBdd();
        $req = $bdd->prepare($sql);
        $req->execute($params);
        return $req;
    }
    
    /**
     * A utiliser pour faire une requête d'insertion afin de récupérer l'ID de l'élément enregistré
     * @param string $sql - requête SQL utilisée en Bindparam si besoin est.
     * @param array $params - tableau des paramètres liés si on utilise une requête préparée.
     * @return mixed
     */
    public static function insertBDD($sql, $params =  []) : mixed {
        $bdd = self::setBdd();
        $req = $bdd->prepare($sql);
        $req->execute($params);
        return $bdd->lastInsertId();
    }


}