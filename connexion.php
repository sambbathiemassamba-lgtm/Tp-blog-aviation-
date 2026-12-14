<?php 
session_start();
require_once 'fonctions/membre.php';

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
    
    $email = $_POST['pseudo'] ?? '';
    $password = $_POST['password'] ?? '';
    
    $erreur = [];

    if (empty($email) || empty($password)) {
        $erreur[] = "Tous les champs sont obligatoires.";
    }else{
        $req = "SELECT * FROM membres WHERE email = :email";
        $stmt = bdd()->prepare($req);
        $stmt->execute([':email' => $email]);
        $membre = $stmt->fetch(PDO::FETCH_OBJ);

        if ($membre && password_verify($password, $membre->password)) {
            
            $_SESSION['user'] = [
                'id' => $membre->id
            ];
            
            header("Location: compte.php"); 

            exit;
        } else {
            
            $erreur[] = "Email ou mot de passe incorrect.";
        } 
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
            <div class="col-xs-12  col-sm-offset-3">
                <h1>Connectez-vous !</h1>
            </div>
        </div>
        
        <!-- message d'erreur -->
        <?php if(!empty($message)): ?>
            <div class="alert alert-danger">
                <?php foreach ($erreur as $messages): ?>
                    <p class="mb-0"><?= htmlspecialchars($messages) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        
        <form method="post" action="">
            <!--<div class="row">
                <div class="col-sm-6 col-sm-offset-3">
                    <div class="message erreur">Ici j'affiche un message d'erreur !</div>
                </div>
            </div>-->
            <div class="row">
                <div class="col-sm-6 col-sm-offset-3">
                    <input type="text" name="pseudo" placeholder="Pseudo *">
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 col-sm-offset-3">
                    <input type="password" name="password" placeholder="Mot de passe *">
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 col-sm-offset-3">
                    <input type="submit" value="Me connecter!">
                </div>
            </div>
        </form>
        <footer>
            <div class="row">
                <div class="col-xs-12">
                    <a href="contact.php">Contact</a> - <a href="mentions.phps">Mentions légales</a> - <a href="https://www.facebook.com/infoprog.tuto">Facebook</a>
                </div>
            </div>
        </footer>
    </div>
</body>
</html>