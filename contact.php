<?php 
require_once 'fonctions/bdd.php';
require_once 'fonctions/blog.php';
$bdd = bdd();


    $nom = $_POST['nom'] ?? null;
    $email = $_POST['email'] ?? null;
    $texte = $_POST['texte'] ?? null;

    $erreurs = contatct($nom, $email, $texte);
  
$success = null;
if (empty($erreurs)) 
{
    $destinataire = "bathie.samb@idologis.fr";
    $sujet = "Message depuis le formulaire de contact";

    $message = "Nom : " . $nom . "\n";
    $message .= "Email : " . $email . "\n\n";
    $message .= "Message :\n" . $texte;

    $headers = "From: " . $email;

    mail($destinataire, $sujet, $message, $headers);
    
    $success = "Votre message a ete bien envoye!";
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
            <div class="col-xs-12">
                <h1>Contactez-moi !</h1>
            </div>
        </div>
        
        <?php if (!empty($erreurs)): ?>
            <div class="alert alert-danger">
                <?php foreach ($erreurs as $erreur): ?>
                    <p class="mb-0"><?= htmlspecialchars($erreur) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>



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
            <div class="row">
                <div class="col-sm-6">
                    <input type="text" name="nom" placeholder="Votre nom *">
                </div>
                <div class="col-sm-6">
                    <input type="text" name="email" placeholder="Votre adresse email *">
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
                    <textarea name="texte" placeholder="En quoi puis-je vous aider ? *"></textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-xs-12">
                    <input type="submit" value="Envoyer!">
                </div>
            </div>
        </form>
        <footer>
            <div class="row">
                <div class="col-xs-12">
                    <a href="contact.php">Contact</a> - <a href="mentions.php">Mentions l�gales</a> - <a href="https://www.facebook.com/infoprog.tuto">Facebook</a>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>