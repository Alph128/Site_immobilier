<?php
session_start();
require_once "database.php";

if (
    !isset($_SESSION["utilisateur"]) ||
    ($_SESSION["utilisateur"]["role"] ?? '') !== "agent"
) {
    header("Location: connection.php");
    exit();
}

if (!isset($_GET['id'], $_GET['action'])) {
    die("Requête invalide");
}

$id = (int) $_GET['id'];

$actions_valides = ['publiee', 'refusee'];

if (!in_array($_GET['action'], $actions_valides)) {
    die("Action non autorisée");
}

$stmt = $pdo->prepare("
    UPDATE proprietes
    SET statut = ?
    WHERE id = ?
");

$stmt->execute([$_GET['action'], $id]);

header("Location: accueil_agent.php");
exit();