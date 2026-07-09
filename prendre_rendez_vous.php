<?php

session_start();
include "database.php";

if(
    !isset($_SESSION["utilisateur"]) ||
    $_SESSION["utilisateur"]["role"] != "client"
){
    header("Location: connection.php");
    exit();
}

if(!isset($_GET["id"])){
    header("Location: accueil_client.php");
    exit();
}

$client_id = $_SESSION["utilisateur"]["id"];
$propriete_id = (int) $_GET["id"];

/* Vérifier doublon */
$check = $pdo->prepare("
    SELECT id 
    FROM demandes_visite 
    WHERE client_id = ? 
    AND propriete_id = ?
");

$check->execute([$client_id, $propriete_id]);

if(!$check->fetch()){

    $stmt = $pdo->prepare("
        INSERT INTO demandes_visite(
            client_id,
            propriete_id,
            date_demande,
            statut
        )
        VALUES(
            ?,
            ?,
            NOW(),
            'en_attente'
        )
    ");

    $stmt->execute([$client_id, $propriete_id]);
}


header("Location: mes_demandes.php");
exit();

?>