<?php

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Intermédiaire</title>
    <?php
    include './src/Utils/head.php';
    ?>
</head>

<body data-bs-theme="dark">
    <header>
        <div class="container">
            <h1>PHP Intermédiaire</h1>
        </div>
    </header>
    <div class="container">
        <?php include './src/Widgets/navbar.php'; ?>
    </div>
    <main class="container">
        <section>
            <article>
                <header>
                    <h2>Exceptions</h2>
                </header>
                <h3>Principes</h3>
                <p>
                    Exception est une classe Php qui existe par défaut.
                    Pour générer une exception dans un programme, il faut l'appeler à l'intéreur de la fonction a tester.
                </p>
                <code>
                    echo multiplier(20, 12);<br />
                    echo multiplier("test", 23);<br />
                    echo multiplier(113, 42);<br />
                </code>
                <?php
                function multiplier($x, $y){
                    if( !is_numeric($x) || !is_numeric($y) ){
                        throw new Exception('Les deux valeurs doivent être numériques');
                    }else{
                        return $x * $y;
                    }
                }

                try{
                    echo multiplier(12, 20);
                    echo multiplier('toto', 20);
                }catch(Exception $e){
                    echo '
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
                    ';
                }

                ?>
                <p>
                    Si on n'utilise pas de try-catch sur des expression lançant des Exceptions,
                    le reste du programme ne continue, ce qui génère des pages incomplètes.
                </p>
                <p>
                    Contrairement au premier exemple, le reste des instructions hors try s'exécutent normalement,
                    donc le reste de la page s'affiche.
                </p>
                <h4>Surcharger Exception : classe étendue personnelle</h4>
                <p>
                    Comme Exception est une classe, il est donc possible de créer sa propre classe étendue d'Exception.
                    En surchargeant les méthodes, on peut filtrer ou ne demander que ses propres exceptions.
                    Par exemple, n'avoir que getMessage() au retour d'une exception.
                </p>
                <?php
                
                ?>
                <h4>Exception dans PDO</h4>
                <p>
                    Il existe des exceptions pour PDO
                </p>
                <p>
                    <?php
                    
                    ?>
                </p>
            </article>
        </section>
    </main>
    <?php
    include './src/Widgets/footer.php';
    ?>
</body>

</html>