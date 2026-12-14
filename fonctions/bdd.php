<?php

function bdd()
{
        try {
        $host = "mysql:host=192.168.82.6;dbname=BlogAviation;charset=utf8";
        $user = "samb";
        $password = "samb";

        $pdo = new PDO($host, $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    } catch (Exception $e) {
        die($e->getMessage());
    }

    
    return $pdo ; 

}

