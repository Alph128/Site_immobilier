<?php
session_start();
include "database.php";

if (!isset($_GET["id"])) {
    die("ID invalide.");
}

$id = $_GET["id"];

$sql = "DELETE FROM proprietes WHERE id = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

header("Location: mes_propriete.php");
exit();