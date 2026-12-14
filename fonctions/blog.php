<?php
require_once 'bdd.php';
// etape 1 du tp 
function articles()
{
    global $bdd ; 
    $req = "SELECT *  
        FROM articles;
";
$articles = $bdd->query($req)->fetchALL(PDO::FETCH_OBJ);

return $articles ; 

}


/*
  etape 2 du tp

*/
// recupreation de l'aritcle passe en parametre
function article(int $id)
{
    $bdd = bdd(); 
    
    $req = "SELECT * FROM articles WHERE id = :id ;";
    
    $stmt = $bdd->prepare($req);
    $stmt->execute([":id" => $id]);
    
    $article = $stmt->fetchAll(PDO::FETCH_OBJ);
    
    return $article;
}
//etape 3 du tp
// Recherche d'un article 
function recherche(string $article): array
{
    $bdd = bdd();
    $requete = "SELECT * FROM articles WHERE titre LIKE :titre OR contenu LIKE :contenu";
    
    $stmt = $bdd->prepare($requete);
    $motCle = '%' . $article . '%';
    
    $stmt->execute([
        ':titre' => $motCle,
        ':contenu' => $motCle
    ]);
    
    return $stmt->fetchAll(PDO::FETCH_OBJ);
}


// compteur du nombre de commentaire
function  nb_commentaires(int $id)
{
    $bdd = bdd(); 
    $commentaire = "SELECT * FROM commentaires " ; 
    
    $stmt = $bdd->prepare($commentaire);
    $stmt->execute();
    
    $articles = $stmt->fetchAll(PDO::FETCH_OBJ);
    
    $compteur = 0 ;
    
    foreach ($articles as $article)
    {
        if($article->id_article == $id)
        {
            $compteur ++ ;
        }
    }
    
    
    return $compteur;
    
}
/*
echo "nb_commentaires de l'artilce 3 est : ". nb_commentaires(3) . "<br/>";
echo "nb_commentaires de l'artilce 4 est : ". nb_commentaires(4) . "<br/>";
echo "nb_commentaires de l'artilce 5  est : ". nb_commentaires(5) . "<br/>";
echo "nb_commentaires de l'artilce 7 est :  ". nb_commentaires(7) . "<br/>";
*/


// recupreration des commentaire,  pseudos et les dates de publications en rapport avec l’article passé en paramètre

function commentaires(int $id) {
    $bdd = bdd();
    
    $req = "SELECT commentaires.commentaire, commentaires.publication, membres.pseudo 
            FROM commentaires 
            JOIN membres ON membres.id = commentaires.id_membre 
            WHERE commentaires.id_article = :id";
            
    $stmt = $bdd->prepare($req);
    $stmt->execute([':id' => $id]);
    
    return $stmt->fetchAll(PDO::FETCH_OBJ);
}



/*
foreach (commentaires(3) as $artilce) {
    echo $artilce->commentaire;
    echo $artilce->pseudo;
    echo $artilce->publication;


    echo '<br/>';
}


*/

// Envoie de mail
function contatct($nom, $email, $texte)
{
    $erreur = [];

    if(empty($nom) || empty($email) || empty($texte))
    {
    $erreur[] = "Tous les champs sont oblogatoires";
    }

    if (!(filter_var($email, FILTER_VALIDATE_EMAIL))) {
    $erreur[] = "L'adresse email n'est pas valide";
    }

    return $erreur;

} 

//var_dump(contatct('test', 'mailin valide', 'messgage'));
//var_dump(contatct());