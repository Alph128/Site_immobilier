<?php

session_start();
require_once "database.php";

include "header_manager.php";

// sécurité manager
if(
    !isset($_SESSION["utilisateur"])
    || $_SESSION["utilisateur"]["role"] != "manager"
){
    header("Location: connection.php");
    exit();
}

// vérifier ID
if(!isset($_GET['id']) || empty($_GET['id'])){
    die("Agent introuvable.");
}

$id = $_GET['id'];

// récupérer agent
$stmt = $pdo->prepare("
    SELECT *
    FROM utilisateurs
    WHERE id = ? AND role = 'agent'
");

$stmt->execute([$id]);

$agent = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$agent){
    die("Agent introuvable.");
}

/*
⚠️ OPTION AVANCÉE :
Si tu as une table d'assignation du style :
assignations(id, agent_id, client_id)

je te mets la requête juste en dessous
*/

$client = [];

if($pdo->query("SHOW TABLES LIKE 'assignations'")->rowCount() > 0){

    $req = $pdo->prepare("
        SELECT u.*
        FROM utilisateurs u
        INNER JOIN assignations a ON a.client_id = u.id
        WHERE a.agent_id = ?
    ");

    $req->execute([$id]);

    $client = $req->fetchAll(PDO::FETCH_ASSOC);
}

?>

<style>

body{
    background:#f4f6f9;
}

.container{
    width:95%;
    margin:40px auto;
}

.card{
    background:white;
    padding:30px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
    margin-bottom:25px;
}

.card h2{
    color:#1e3a8a;
    margin-bottom:20px;
    border-bottom:2px solid #e5e7eb;
    padding-bottom:10px;
}

.info-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
}

.info{
    background:#f8fafc;
    padding:15px;
    border-radius:12px;
    border-left:4px solid #2563eb;
}

.info b{
    color:#1e3a8a;
}

.badge{
    display:inline-block;
    margin-top:15px;
    background:#16a34a;
    color:white;
    padding:8px 15px;
    border-radius:30px;
    font-weight:bold;
}

.table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
    background:white;
}

.table th{
    background:#1e3a8a;
    color:white;
    padding:15px;
}

.table td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #e5e7eb;
}

.table tr:hover{
    background:#f8fafc;
}

.empty{
    text-align:center;
    padding:30px;
    color:#64748b;
    font-size:16px;
}

.count{
    color:#64748b;
    margin-bottom:15px;
    font-weight:bold;
}

.btn-retour{
    display:inline-block;
    background:#2563eb;
    color:white;
    text-decoration:none;
    padding:12px 20px;
    border-radius:10px;
    margin-top:20px;
    transition:.3s;
    font-weight:bold;
}

.btn-retour:hover{
    transform:translateY(-3px);
    box-shadow:0 8px 20px rgba(37,99,235,.3);
}

</style>

<div class="container">

<!-- INFO AGENT -->
<div class="card">

    <h2>Détails de l'agent</h2>

    <div class="info-grid">

        <div class="info">
            <b>Nom</b><br>
            <?= htmlspecialchars($agent['nom']) ?>
        </div>

        <div class="info">
            <b>Prénom</b><br>
            <?= htmlspecialchars($agent['prenom']) ?>
        </div>

        <div class="info">
            <b>Email</b><br>
            <?= htmlspecialchars($agent['email']) ?>
        </div>

        <div class="info">
            <b>Téléphone</b><br>
            <?= htmlspecialchars($agent['telephone']) ?>
        </div>

        <div class="info">
            <b>Identifiant</b><br>
            <?= htmlspecialchars($agent['identifiant']) ?>
        </div>

    </div>

    <span class="badge">Agent</span>

</div>


</div>

<!-- CLIENTS ASSIGNÉS -->
<div class="card">

    <h2>Clients assignés</h2>
    <p class="count">
    <?= count($client); ?> client(s) assigné(s)
</p>

    <?php if(count($client) > 0): ?>

        <table class="table">

            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
            </tr>

            <?php foreach($client as $c): ?>

            <tr>
                <td><?= htmlspecialchars($c['nom']) ?></td>
                <td><?= htmlspecialchars($c['prenom']) ?></td>
                <td><?= htmlspecialchars($c['email']) ?></td>
                <td><?= htmlspecialchars($c['telephone']) ?></td>
            </tr>

            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <div class="empty">
            Aucun client assigné à cet agent.
        </div>

    <?php endif; ?>
<a href="agents.php" class="btn-retour">
     Retour à la liste des agents
</a>
</div>

</div>