<?php

session_start();
require_once "database.php";

include "header_manager.php";

// sécurité manager
if(
    !isset($_SESSION["utilisateur"]) ||
    $_SESSION["utilisateur"]["role"] != "manager"
){
    header("Location: connection.php");
    exit();
}

// vérifier ID client
if(!isset($_GET['id']) || empty($_GET['id'])){
    die("Client introuvable.");
}

$id = $_GET['id'];

/*
Récupérer le client
*/
$stmt = $pdo->prepare("
    SELECT *
    FROM utilisateurs
    WHERE id = ? AND role = 'client'
");

$stmt->execute([$id]);

$client = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$client){
    die("Client introuvable.");
}

/*
Récupérer l'agent assigné via table assignations
*/
$agent = null;

$req = $pdo->prepare("
    SELECT u.*
    FROM utilisateurs u
    INNER JOIN assignations a ON a.agent_id = u.id
    WHERE a.client_id = ?
    LIMIT 1
");

$req->execute([$id]);

$agent = $req->fetch(PDO::FETCH_ASSOC);

?>

<style>

.container{
    width:90%;
    margin:30px auto;
}

.card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
    margin-bottom:20px;
}

h2{
    margin-bottom:10px;
}

.info{
    margin:8px 0;
}

.badge-client{
    background:#2563eb;
    color:white;
    padding:5px 10px;
    border-radius:5px;
}

.badge-agent{
    background:#28a745;
    color:white;
    padding:5px 10px;
    border-radius:5px;
}

.empty{
    padding:10px;
    color:#666;
}

form select, form button{
    padding:10px;
    margin-top:10px;
    width:100%;
}

form button{
    background:#1e3a8a;
    color:white;
    border:none;
    cursor:pointer;
}

form button:hover{
    background:#1d4ed8;
}

</style>

<div class="container">

<!-- CLIENT -->
<div class="card">

    <h2>Détails Client</h2>

    <div class="info"><b>Nom :</b> <?= htmlspecialchars($client['nom']) ?></div>
    <div class="info"><b>Prénom :</b> <?= htmlspecialchars($client['prenom']) ?></div>
    <div class="info"><b>Email :</b> <?= htmlspecialchars($client['email']) ?></div>
    <div class="info"><b>Téléphone :</b> <?= htmlspecialchars($client['telephone']) ?></div>
    <div class="info"><b>Identifiant :</b> <?= htmlspecialchars($client['identifiant']) ?></div>

    <div class="info">
        <span class="badge-client">Client</span>
    </div>

</div>

<!-- AGENT -->
<div class="card">

    <h2>Agent assigné</h2>

    <?php if($agent): ?>

        <div class="info"><b>Nom :</b> <?= htmlspecialchars($agent['nom']) ?></div>
        <div class="info"><b>Prénom :</b> <?= htmlspecialchars($agent['prenom']) ?></div>
        <div class="info"><b>Email :</b> <?= htmlspecialchars($agent['email']) ?></div>
        <div class="info"><b>Téléphone :</b> <?= htmlspecialchars($agent['telephone']) ?></div>
        <div class="info"><b>Identifiant :</b> <?= htmlspecialchars($agent['identifiant']) ?></div>

        <div class="info">
            <span class="badge-agent">Agent assigné</span>
        </div>

    <?php else: ?>

        <div class="empty">
            Aucun agent assigné à ce client.
        </div>

    <?php endif; ?>

</div>

</div>
<?php include "footer.php"; ?>