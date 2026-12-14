<?php 
session_start();
require_once 'fonctions/bdd.php';

$bdd = bdd();
$user_id = $_SESSION['user']['id'] ?? null;

if (!empty($user_id)) {
    $req = "SELECT * FROM membres LEFT JOIN commentaires ON membres.id = commentaires.id_membre WHERE membres.id = :id";
    
    $stmt = $bdd->prepare($req);
    $stmt->execute([':id' => $user_id]); 
    
    $resultat = $stmt->fetchAll(PDO::FETCH_OBJ);
    
    foreach ($resultat as $resultats)
    {
        
    }
}
?>



<?php if(isset($_SESSION['user'])):?>
<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Accueil</title>
        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
        <link rel="stylesheet" href="main.css">
    </head>
    <body>
        <header>
            <div class="container">
                <div class="row">
                    <div class="col-sm-2"> 
                        <a href="index.php">L'aviation</a>
                    </div>
                    <div class="col-sm-10">
                        <nav>
                            <ul>
                                <li><a href="index.php">Accueil</a></li>
                                <li><a href="contact.php">Contact</a></li>
                                <?php if(!(isset($_SESSION['user']))):?>
                                    <li><a href="connexion.php">Connexion</a></li>
                                    <li><a href="inscription.php">Inscription</a></li> 
                                <?php else: ?>
                                    <li><a href="compte.php">Mon compte</a></li>
                                    <li><a href="deconnexion.php">Déonnexion</a></li>
                                <?php  endif;?>
                            </ul>
                        </nav>
                    </div>
                </div>
            </div>
        </header>
    </header>
    <div class="container commentaires">
        <div class="row">
            <div class="col-xs-12">
                <h1>Bienvenue <?= $resultats->pseudo ?> !</h1>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <!-- <p>Adresse e-mail : pseudo@gmail</p> --> 
                <p>Adresse e-mail : <?= $resultats->email ?></p>

            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <h1>Derniers commentaires !</h1>
            </div>
        </div>
        <div class="row commentaire">
            <div class="col-xs-12">
                <!-- <p class="date">Posté par Pseudo le <time datetime="2015-10-20 20:29">20 octobre 2015 à 20:29</time> :</p> -->
                <p class="date">Posté par Pseudo le <time datetime="2015-10-20 20:29"> <?= $resultats->publication ?></time> :</p>

                <!-- <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Numquam deserunt, necessitatibus reprehenderit asperiores quaerat reiciendis minus totam rerum quis aliquam laborum laboriosam deleniti inventore dolor debitis recusandae, dolorum doloribus! Laborum.</p> -->
                <p> <?=$resultats->commentaire ?></p>

            </div>
        </div>
        
        <!-- 
        <div class="row commentaire">
            <div class="col-xs-12">
                <p class="date">Posté par Pseudo le <time datetime="2015-10-20 20:29">20 octobre 2015 à 20:29</time> :</p>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Numquam deserunt, necessitatibus reprehenderit asperiores quaerat reiciendis minus totam rerum quis aliquam laborum laboriosam deleniti inventore dolor debitis recusandae, dolorum doloribus! Laborum.</p>
            </div>
        </div>
        <div class="row commentaire">
            <div class="col-xs-12">
                <p class="date">Posté par Pseudo le <time datetime="2015-10-20 20:29">20 octobre 2015 à 20:29</time> :</p>
                <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Numquam deserunt, necessitatibus reprehenderit asperiores quaerat reiciendis minus totam rerum quis aliquam laborum laboriosam deleniti inventore dolor debitis recusandae, dolorum doloribus! Laborum.</p>
            </div>
        </div>
        -->
        <footer>
            <div class="row">
                <div class="col-xs-12">
                    <a href="contact.html">Contact</a> - <a href="mentions.html">Mentions légales</a> - <a href="https://www.facebook.com/infoprog.tuto">Facebook</a>
                </div>
            </div>
        </footer>
    </div>
</body>
</html> 

 <?php else:?>
        <?php header('Location: index.php') ?>
 <?php endif; ?>
