<?php
session_start();
include "database.php";

if(!isset($_SESSION["utilisateur"]) || $_SESSION["utilisateur"]["role"] != "agent"){
    header("Location: connection.php");
    exit();
}

$id = $_POST["id"] ?? null;
$action = $_POST["action"] ?? null;

if(!$id || !$action){
    die("Données invalides");
}

if($action == "valider"){

    $date_visite = $_POST["date_visite"] ?? null;
    $message = $_POST["message"] ?? null;

    $stmt = $pdo->prepare("
        UPDATE demandes_visite
        SET date_visite = ?, message = ?, statut = 'validee'
        WHERE id = ?
    ");

    $stmt->execute([$date_visite, $message, $id]);

}else{

    $stmt = $pdo->prepare("
        UPDATE demandes_visite
        SET statut = 'refusee'
        WHERE id = ?
    ");

    $stmt->execute([$id]);
}

header("Location: demande_visites.php");
exit();
?>