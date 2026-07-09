<?php

session_start();
require_once "database.php";

if(!isset($_SESSION["utilisateur"]) || $_SESSION["utilisateur"]["role"] != "manager"){
    header("Location: connection.php");
    exit();
}

if(!isset($_GET['id']) || !isset($_POST['agent_id'])){
    die("Erreur.");
}

$client_id = $_GET['id'];
$agent_id = $_POST['agent_id'];

/*
UPDATE assignation existante
*/
$check = $pdo->prepare("
    SELECT * FROM assignations WHERE client_id = ?
");

$check->execute([$client_id]);

if($check->rowCount() > 0){

    $update = $pdo->prepare("
        UPDATE assignations
        SET agent_id = ?
        WHERE client_id = ?
    ");

    $update->execute([$agent_id, $client_id]);

}else{

    $insert = $pdo->prepare("
        INSERT INTO assignations(agent_id, client_id)
        VALUES(?, ?)
    ");

    $insert->execute([$agent_id, $client_id]);
}

header("Location: detail_client.php?id=".$client_id);
exit();