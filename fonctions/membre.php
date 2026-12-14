<?php
session_status();
require_once 'bdd.php';

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

// fonction inscription permettre l'enregistrement d'un nouveau membre 

function inscription(string $pseudo, string $email, string $emailconf, string $password, string $passwordconf) : array
{
    
    
    $pdo = bdd();
    $req =  "SELECT * FROM membres";
    
    $stmt = $pdo->prepare($req);
    $stmt->execute();
    
    $verif = $stmt->fetch(PDO::FETCH_OBJ);
    
    $erreur = [];
    
    if(
        empty($pseudo) || 
        empty($email) ||  
        empty($emailconf) || 
        empty($password) || 
        empty($passwordconf)
    )
    {
        $erreur[] = "Tous les champs sont obligatoire";
    }
    
    if($pseudo == $verif->pseudo)
    {
        $erreur[] = "Ce pseudo est deja pris";
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !filter_var($emailconf, FILTER_VALIDATE_EMAIL)) {
        $erreur[] = "L'adresse email n'est pas valide";
    }

    
    
    if($email == $verif->email)
    {
        $erreur[] = "L'adresse email existe deja";
    }
    
    if($email != $emailconf)
    {
        $erreur[] = "L'adresse eamil de confirmation est incorrecte";
    }
    
    if(empty($erreur))
    {
        $insert = "INSERT INTO membres(pseudo, email, password) VALUES(:pseudo, :email, :password)";
        
        $membre = $pdo->prepare($insert);
        $membre->execute([
            ':pseudo' => $pseudo,
            ':email' => $email,
            ':password' => password_hash($password, PASSWORD_DEFAULT)
        ]);
    } 
    
    return $erreur ; 
    
    
}


//$test1 = inscription('samb', "eamilpasvalide", "samb121", '231', '');

//var_dump($test1); 


function connection(string $email, string $password): array
{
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
            
            header("Location: ../compte.php"); 

            exit;
        } else {
            
            $erreur[] = "Email ou mot de passe incorrect.";
        } 
    }
    
    return $erreur;     

}
