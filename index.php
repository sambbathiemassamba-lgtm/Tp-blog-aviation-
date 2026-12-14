<?php
session_start();
require_once 'fonctions/bdd.php';
require_once 'fonctions/blog.php';
$bdd = bdd();
$articles = null;

if(empty($_POST['query']))
{
    $articles = articles();
} else {
    $query = $_POST['query'];
    $articles = recherche($query);
}


?> 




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
        <div class="container article">
            <div class="row">
                <form method="post" action="">
                    <div class="col-sm-10">
                        <input type="text" name="query" placeholder="Rechercher un article ...">
                    </div>
                    <div class="col-sm-2">
                        <input type="submit" value="OK!"> 
                    </div>
                </form>
            </div>
            <div class="row">
                <?php foreach ($articles as $article): ?>
                    <div class="col-md-4 col-sm-6">

                        <article>
                            <img src="img/<?= $article->image ?>" alt="https://placeimg.com/640/480/people">
                            <p class="date">Posté le <time datetime="2015-10-20 20:29"><?= $article->publication ?></time></p>
                            <h1><?= $article->titre ?></h1>
                            <p><?= $article->accroche ?></p>
                            <?php if(article($article->id) != null): ?>
                            
                            <form action="article.php" method="GET">
                                <input type="hidden" name="id" value="<?= $article->id; ?>" />
                                <input type="submit" value="Lire l'article" />
                            </form>

                            <!-- <a href="article.php?id=<?= $article->id; ?>"></a> -->
                            <?php else: ?>
                                <a href="index.php">Lire l'article</a>
                            <?php endif; ?>
                        </article>
                    </div>
                <?php endforeach; ?>

                <!-- comment 
                <div class="col-md-4 col-sm-6">
                    <article>
                        <img src="https://placeimg.com/640/480/people" alt="https://placeimg.com/640/480/people">
                        <p class="date">Posté le <time datetime="2015-10-20 20:29">20 octobre 2015 à 20:29</time></p>
                        <h1>Title</h1>
                        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Fugit similique eum sequi! Culpa quam earum, iusto atque incidunt porro ad quae sint, doloremque molestiae qui recusandae repudiandae sequi eius eos.</p>
                        <a href="article.html">Lire l'article</a>
                    </article>
                </div>
       
                -->
            </div>
            <footer>
                <div class="row">
                    <div class="col-xs-12">
                        <a href="contact.php">Contact</a> - <a href="mentions.php">Mentions légales</a> - <a href="https://www.facebook.com/infoprog.tuto">Facebook</a>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>