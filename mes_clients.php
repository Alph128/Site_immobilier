<?php

session_start();
require_once "database.php";

// sécurité : seul agent connecté
if(
    !isset($_SESSION["utilisateur"]) ||
    $_SESSION["utilisateur"]["role"] != "agent"
){
    header("Location: connection.php");
    exit();
}

include "header_agent.php";

$agent_id = $_SESSION["utilisateur"]["id"];

/*
Clients assignés (si table assignations existe)
*/
$clients = [];

if($pdo->query("SHOW TABLES LIKE 'assignations'")->rowCount() > 0){

    $stmt = $pdo->prepare("
        SELECT u.*
        FROM utilisateurs u
        INNER JOIN assignations a ON a.client_id = u.id
        WHERE a.agent_id = ?
    ");

    $stmt->execute([$agent_id]);

    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$total_clients = count($clients);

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

.dashboard{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
    gap:15px;
    margin-bottom:20px;
}

.box{
    background:#1e3a8a;
    color:white;
    padding:20px;
    border-radius:10px;
    text-align:center;
}

.box h2{
    margin:0;
    font-size:28px;
}

.box p{
    margin:5px 0 0;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#1e3a8a;
    color:white;
    padding:10px;
}

td{
    padding:10px;
    border:1px solid #ddd;
    text-align:center;
}

.empty{
    padding:10px;
    color:#666;
}

.badge{
    background:#28a745;
    color:white;
    padding:5px 10px;
    border-radius:5px;
    font-size:13px;
}

</style>

<div class="container">

<!-- INFO AGENT -->
<div class="card">

    <h2>Bienvenue <?= htmlspecialchars($_SESSION["utilisateur"]["prenom"]) ?></h2>

    <p>Identifiant : <b><?= htmlspecialchars($_SESSION["utilisateur"]["identifiant"]) ?></b></p>

    <span class="badge">Agent</span>

</div>

<!-- DASHBOARD -->
<div class="dashboard">

    <div class="box">
        <h2><?= $total_clients ?></h2>
        <p>Clients assignés</p>
    </div>

    <div class="box">
        <h2>0</h2>
        <p>Visites (à venir)</p>
    </div>

    <div class="box">
        <h2>0</h2>
        <p>Messages</p>
    </div>

</div>

<!-- LISTE CLIENTS -->
<div class="card">

    <h2>Mes clients</h2>

    <?php if($total_clients > 0): ?>

        <table>

            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Téléphone</th>
            </tr>

            <?php foreach($clients as $c): ?>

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
            Aucun client assigné pour le moment.
        </div>

    <?php endif; ?>

</div>

</div>