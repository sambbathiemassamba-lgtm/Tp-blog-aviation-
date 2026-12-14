<?php 
session_start();
require_once 'fonctions/bdd.php';
require_once 'fonctions/blog.php';
$bdd = bdd();
if(isset($_GET['id']))
{
    $id = $_GET['id'] ; 
    $articles = article($id);
    
    $nb_commentaires = nb_commentaires($id);
    $commentaires = commentaires($id);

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
     
        <?php foreach ($articles as $article): ?>
            <div class="row">
                <article>
                    <div class="col-sm-5">
                        <img src="img/<?= $article->image ?>" alt="https://placeimg.com/640/480/people">
                    </div>

                    <div class="col-sm-7">
                        <p class="date">Posté le <time datetime="2015-10-20 20:29"><?= $article->publication ?></time></p>
                        <h1><?= $article->titre ?></h1>
                        <p><?= $article->accroche ?></p>
                        <!-- <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Libero totam, nobis numquam incidunt consequatur nihil sit laborum! Autem numquam magnam veritatis praesentium nemo, blanditiis quaerat distinctio modi veniam itaque debitis. Beatae repudiandae cupiditate, magni hic sequi accusamus. Alias et maiores quidem quam possimus numquam ullam, non consectetur voluptas quo? Nulla ipsa neque aliquam, reprehenderit voluptate quisquam, nisi quas dolor placeat ab magnam fugit nam esse pariatur voluptatem repellat! Nostrum cumque quos necessitatibus ipsum reiciendis itaque ad tempora reprehenderit eius saepe esse illum consequatur accusamus aspernatur voluptas fugiat quo accusantium architecto, enim. Perferendis qui obcaecati, doloremque. Repellat dolores modi molestiae, et molestias at sunt consequuntur aut. Distinctio ratione voluptatem, eaque necessitatibus vel voluptas debitis. Commodi ut iusto libero alias corporis nesciunt nulla, id fugiat quis est explicabo perferendis aliquam numquam veniam odit, qui nihil vitae deserunt consequatur unde deleniti, porro. Fugiat, excepturi doloremque deserunt et asperiores amet est! Quod, animi, delectus.</p> -->
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- commentaire  -->
    <div class="container commentaires">
        <div class="row">
            <div class="col-xs-12">
                <h1>Commentaires (<?= $nb_commentaires ?>)</h1>
            </div>
        </div>
        
        <?php foreach ($commentaires as $commentaire):?>
            <div class="row commentaire">
                <div class="col-xs-12">
                    <p class="date">Posté par <!<!-- Pseudo --> <?= $commentaire->pseudo?> le <time datetime="2015-10-20 20:29"><!<!-- 20 octobre 2015 à 20:29 --> <?= $commentaire->publication ?></time> :</p>
                    <p><!<!--  Lorem ipsum dolor sit amet, consectetur adipisicing elit. Numquam deserunt, necessitatibus reprehenderit asperiores quaerat reiciendis minus totam rerum quis aliquam laborum laboriosam deleniti inventore dolor debitis recusandae, dolorum doloribus! Laborum. --> <?= $commentaire->commentaire ?></p>
                </div>
            </div>
        <?php endforeach;?>
        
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
        <div class="row">
            <div class="col-xs-12">
                <form method="post" action="">
                    <!--<div class="row">
                        <div class="col-xs-12">
                            <div class="message erreur">Ici j'affiche un message d'erreur !</div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-xs-12">
                            <div class="message confirmation">Ici j'affiche un message de confirmation !</div>
                        </div>
                    </div>-->
                <?php if((isset($_SESSION['user']))):?>
                    <textarea name="commentaire" placeholder="Votre commentaire *"></textarea>
                    <input type="submit" value="Commenter">
                <?php endif; ?> 
                </form>
            </div>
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