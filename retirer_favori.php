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
    header("Location: mes_favoris.php");
    exit();
}

$client_id = $_SESSION["utilisateur"]["id"];
$propriete_id = (int) $_GET["id"];

$stmt = $pdo->prepare("
    DELETE FROM favoris
    WHERE client_id = ?
    AND propriete_id = ?
");

$stmt->execute([$client_id, $propriete_id]);

header("Location: mes_favoris.php");
exit();

?>