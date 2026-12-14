<?php
require_once "fonctions/membre.php";

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    $success = '';
    $pseudo = $_POST['pseudo'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $emailconf = $_POST['emailconf'] ?? '';
    $passwordconf = $_POST['passwordconf'] ?? '';
    
    $message =  inscription($pseudo, $email, $emailconf, $password, $passwordconf);
    
    if(empty($message))
    {
        $success = 'Votre inscription a ete enrigistres';
    }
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
    </header>
    <div class="container">
        <div class="row">
            <div class="col-xs-12 col-sm-offset-3">
                <h1>Inscription sur le blog L'avaition!</h1>
            </div>
        </div>
        <!-- message d'erreur -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-danger">
                <?php foreach ($message as $messages): ?>
                    <p class="mb-0"><?= htmlspecialchars($messages) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php if(!empty($success)) : ?>
            <div class="alert alert-success">
               <p class="mb-0"><?= $success?></p>
            </div>
        <?php endif;?>
        
        <form method="POST" action="">
            <!--<div class="row">
                <div class="col-sm-6 col-sm-offset-3">
                    <div class="message erreur">Ici j'affiche un message d'erreur !</div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 col-sm-offset-3">
                    <div class="message confirmation">Ici j'affiche un message de confirmation !</div>
                </div>
            </div>-->
            <div class="row">
                <div class="col-sm-6 col-sm-offset-3">
                    <input type="text" name="pseudo" placeholder="Pseudo *">
                </div>
                <div class="col-sm-6 col-sm-offset-3">
                    <input type="text" name="email" placeholder="Adresse e-mail *">
                </div>
                <div class="col-sm-6 col-sm-offset-3">
                    <input type="text" name="emailconf" placeholder="Verification de l'e-mail *">
                </div>
                <div class="col-sm-6 col-sm-offset-3">
                    <input type="password" name="password" placeholder="Mot de passe *">
                </div>
                <div class="col-sm-6 col-sm-offset-3">
                    <input type="password" name="passwordconf" placeholder="Verification du mot de passe *">
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 col-sm-offset-3">
                    <input type="submit" value="M'inscrire!">
                </div>
            </div>
        </form>
        <footer>
            <div class="row">
                <div class="col-xs-12">
                    <a href="contact.php">Contact</a> - <a href="mentions.php">Mentions legales</a> - <a href="https://www.facebook.com/infoprog.tuto">Facebook</a>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>