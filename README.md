# Tp-blog-aviation-
Blog PHP responsive consacré aux avions, comprenant articles, commentaires, compte utilisateur et interface d’administration.  Technologies PHP HTML / CSS Bootstrap 3 MySQL / MariaDB

#Etape 1 : Affichage des articles de la bdd :
Changement du format des fichiers de html à php

Effectuer les modification pour avoir les fichiers de bootstrap en local dans le dossier « bootstrap »

Ajouter le dossier « fonctions » qui contiendra les fichiers blog.php et bdd.php

Dans bdd.php, créer la fonction  « bdd() » qui permettra la connexion à la base de donnée

Dans blog.php, créer la fonction « articles() » qui renverra un tableau contenant les articles presents dans la base de donnée, ainsi que la fonction « formatage_date ($publication) » qui renverra la date au format correspondant à l’exemple suivant « 20 octobre 2023 à 13h11 »

Modifier le fichier « index.php » pour qu’il affiche les articles contenus dans la base de donnée


#Etape 2 : Affichage d'un article des commentaires :

Dans blog.php, créer la fonction « article($id) » qui renverra une variable de type tableau contenant l’article correspondant à l’id passé en paramètre si cet article est bien présent dans la base de donnée sinon on rechargera la page d’accueil « index.php »

Effectuer les modifications dans le fichier « index .php » pour que, lorsque l’on clique sur « Lire l’article » l’article s’affiche correctement dans la page article.php

Dans blog.php, créer la fonction « nb_commentaires($id) » qui renverra le nombre de commentaire(s) en rapport avec l’article passé en paramètre.

Dans blog.php, créer la fonction « commentaires($id) » qui renverra sous forme de tableau, une variable contenant les commentaires, les pseudos et les dates de publications en rapport avec l’article passé en paramètre 


#Etape 3 : Formulaire de recherche :
 
Modifier le fichier « index.php » en vous inspirant de la capture d’écran ci-dessous

Dans le fichier « blog.php », créer la fonction recherche() qui renverra la liste des articles qui contiennent le mot clé dans leur titre ou dans leur contenu.

Valider le bon fonctionnement du formulaire de recherche à l'aide d'exemples. 

#Etape 4 : Formulaire de contact :
On s’intéresse maintenant à la page "contact.php"
Pre requis : Installer et configurer le paquet "msmtp" sur votre serveur pour l'envoi de mail 
Effectuer les modifications dans le fichier « contact.php » suivant l'exemple ci-dessous
Dans contact.php, créer la fonction « contatct() » qui renverra, sous forme de tableau, la ou les erreurs de saisis dans le formulaire de contact ou un tableau vide si aucune erreur, dans ce cas il y aura envoi du mail ainsi que l'affichage du message "Message envoyé !" 

#Etape 5 : Gestion des membres, inscription
On s’intéresse maintenant à la page "inscription.php" 
Dans le repertoire fonctions, créer le fichier "membre.php" qui contiendra la fonction inscription()
La fonction inscription() doit permettre l'enregistrement d'un nouveau membre à partir de la page inscription.php après avoir vérifié la conformité de tout les champs ( pseudo qui n'est pas deja utilisé, adresse mail au bon format et identique à l'adresse mail de confirmation, mot de passe identique au mot de passe de confirmation ) Le mot de passe sera hashé avec la fonction php "password_hash" 


#Etape 6 : Gestion des membres, connexion et deconnexion
Mettre en place une variable de session $_SESSION[‘membre’] qui contiendra l’id du membre lorsqu’il est connecté.

Lorsque cette variable est définie, le header de vos pages doit posséder les liens « Mon compte » et « Déconnexion » à la place de « Connexion » et « Inscription » (voir en rouge ci-dessous)

Le lien « Mon Compte » permettra l’affichage des différents commentaires du membre connecté et le lien « Deconnexion » supprimera la variable de session et rechargera la page d’accueil.

La page ‘article.php’ doit permettre à un membre connecté de pouvoir saisir un commentaire.


