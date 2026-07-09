<?php

session_start();

include "database.php";

/*
|--------------------------------------------------------------------------
| VERIFICATION CONNEXION
|--------------------------------------------------------------------------
*/

if(
    !isset($_SESSION["utilisateur"])
    || $_SESSION["utilisateur"]["role"] != "client"
){

    header("Location: connection.php");
    exit();
}

/*
|--------------------------------------------------------------------------
| VERIFICATION ID PROPRIETE
|--------------------------------------------------------------------------
*/

if(!isset($_GET["id"])){

    header("Location: accueil_client.php");
    exit();
}

$client_id = $_SESSION["utilisateur"]["id"];

$propriete_id = (int) $_GET["id"];

/*
|--------------------------------------------------------------------------
| EVITER LES DOUBLONS
|--------------------------------------------------------------------------
*/

$check = $pdo->prepare("

    SELECT id

    FROM favoris

    WHERE client_id = ?

    AND propriete_id = ?

");

$check->execute([

    $client_id,

    $propriete_id

]);

if(!$check->fetch()){

    $sql = "

        INSERT INTO favoris(

            client_id,

            propriete_id

        )

        VALUES(

            ?,

            ?

        )

    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([

        $client_id,

        $propriete_id

    ]);
}

/*
|--------------------------------------------------------------------------
| REDIRECTION
|--------------------------------------------------------------------------
*/

header("Location: mes_favoris.php");
exit();

?>