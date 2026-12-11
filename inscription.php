<!-- L'entete du site  -->
<?php require_once 'header.php'?>
    <div class="container">
        <div class="row">
            <div class="col-xs-12 col-sm-offset-3">
                <h1>Inscription sur le blog L'avaition!</h1>
            </div>
        </div>
        <form method="post" action="">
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
                    <input type="text" name="emailconf" placeholder="Vérification de l'e-mail *">
                </div>
                <div class="col-sm-6 col-sm-offset-3">
                    <input type="password" name="password" placeholder="Mot de passe *">
                </div>
                <div class="col-sm-6 col-sm-offset-3">
                    <input type="password" name="passwordconf" placeholder="Vérification du mot de passe *">
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 col-sm-offset-3">
                    <input type="submit" value="M'inscrire!">
                </div>
            </div>
        </form>
<!-- Le pied du site -->
 <?php require_once 'footer.php' ?>