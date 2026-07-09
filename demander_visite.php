<?php

session_start();

include "database.php";

if (!isset($_SESSION["id"])) {

    header("Location: accueil_client.php");

    exit();
}

$client_id = $_SESSION["id"];

$propriete_id = $_GET["id"];

$sql = "INSERT INTO demandes_visite
(
    client_id,
    propriete_id
)

VALUES
(
    :client_id,
    :propriete_id
)";

$stmt = $pdo->prepare($sql);

$stmt->execute([

    "client_id" => $client_id,

    "propriete_id" => $propriete_id
]);

header("Location: mes_demandes.php");

exit();
?>