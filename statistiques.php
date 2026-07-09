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

/*
STATS USERS
*/
$clients = $pdo->query("
    SELECT COUNT(*) 
    FROM utilisateurs 
    WHERE role = 'client'
")->fetchColumn();

$bailleurs = $pdo->query("
    SELECT COUNT(*) 
    FROM utilisateurs 
    WHERE role = 'bailleur'
")->fetchColumn();

$agents = $pdo->query("
    SELECT COUNT(*) 
    FROM utilisateurs 
    WHERE role = 'agent'
")->fetchColumn();

/*
STATS PROPRIÉTÉS
*/
$total = $pdo->query("
    SELECT COUNT(*)
    FROM proprietes
    WHERE statut != 'retiree'
")->fetchColumn();

$attente = $pdo->query("
    SELECT COUNT(*) FROM proprietes 
    WHERE statut = 'en_attente'
")->fetchColumn();

$publiees = $pdo->query("
    SELECT COUNT(*) FROM proprietes 
    WHERE statut = 'publiee'
")->fetchColumn();

$refusees = $pdo->query("
    SELECT COUNT(*) FROM proprietes 
    WHERE statut = 'refusee'
")->fetchColumn();

$retirees = $pdo->query("
    SELECT COUNT(*) FROM proprietes 
    WHERE statut = 'retiree'
")->fetchColumn();
$visites = $pdo->query("
    SELECT
        DATE_FORMAT(date_demande, '%Y-%m') AS mois,
        COUNT(*) AS total
    FROM demandes_visite
    GROUP BY mois
    ORDER BY mois DESC
")->fetchAll(PDO::FETCH_ASSOC);

/*
STATS ASSIGNATIONS (si existe)
*/
$assignations = 0;

if($pdo->query("SHOW TABLES LIKE 'assignations'")->rowCount() > 0){

    $assignations = $pdo->query("
        SELECT COUNT(*) 
        FROM assignations
    ")->fetchColumn();

$maisons = $pdo->query("
    SELECT COUNT(*)
    FROM proprietes
    WHERE type='Maison'
")->fetchColumn();

$villas = $pdo->query("
    SELECT COUNT(*)
    FROM proprietes
    WHERE type='Villa'
")->fetchColumn();

$terrains = $pdo->query("
    SELECT COUNT(*)
    FROM proprietes
    WHERE type='Terrain'
")->fetchColumn();

$appartements = $pdo->query("
    SELECT COUNT(*)
    FROM proprietes
    WHERE type='Appartement'
")->fetchColumn();




}

?>

<style>

body{
    margin:0;
    font-family:Arial, Helvetica, sans-serif;
    background:#f4f7fc;
}

.container{
    width:95%;
    margin:40px auto;
}

h1{
    color:#1e3a8a;
    text-align:center;
    margin-bottom:35px;
    font-size:36px;
}

h2{
    color:#334155;
    margin:40px 0 20px;
    padding-left:15px;
    border-left:5px solid #2563eb;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(240px,1fr));
    gap:20px;
}

.card{
    background:white;
    padding:25px;
    border-radius:18px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    transition:.3s;
    text-align:center;
}

.card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

.card h2{
    border:none;
    padding:0;
    margin:0;
    font-size:40px;
    font-weight:bold;
}

.card p{
    margin-top:10px;
    color:#64748b;
    font-size:15px;
    font-weight:bold;
}

/* Couleurs des cartes */

.clients{
    border-top:6px solid #2563eb;
}

.bailleurs{
    border-top:6px solid #f59e0b;
}

.agents{
    border-top:6px solid #16a34a;
}

.total{
    border-top:6px solid #7c3aed;
}

.attente{
    border-top:6px solid #facc15;
}

.publiees{
    border-top:6px solid #22c55e;
}

.refusees{
    border-top:6px solid #ef4444;
}

.retirees{
    border-top:6px solid #64748b;
}

.visites{
    border-top:6px solid #06b6d4;
}

.assignations{
    border-top:6px solid #ec4899;
}

.maisons{
    border-top:6px solid #8b5cf6;
}

.villas{
    border-top:6px solid #0ea5e9;
}

.terrains{
    border-top:6px solid #14b8a6;
}

.appartements{
    border-top:6px solid #f97316;
}

/* Responsive */

@media(max-width:768px){

    .container{
        width:95%;
    }

    h1{
        font-size:28px;
    }

    .card h2{
        font-size:32px;
    }
}
</style>

<div class="container">
    <h1>
 Tableau de bord Manager
</h1>


<h2>Utilisateurs et personnel</h2>

<div class="grid">

    <div class="card clients">
        <h2><?= $clients ?></h2>
        <p>Clients</p>
    </div>

    <div class="card bailleurs">
        <h2><?= $bailleurs ?></h2>
        <p>Bailleurs</p>
    </div>

    <div class="card agents">
        <h2><?= $agents ?></h2>
        <p>Agents</p>
    </div>

</div>

<br>

<h2>Statuts des propriétés</h2>

<div class="grid">

    <div class="card attente">
        <h2><?= $attente ?></h2>
        <p>En attente</p>
    </div>

    <div class="card publiees">
        <h2><?= $publiees ?></h2>
        <p>Publiées</p>
    </div>

    <div class="card refusees">
        <h2><?= $refusees ?></h2>
        <p>Refusées</p>
    </div>

    <div class="card retirees">
        <h2><?= $retirees ?></h2>
        <p>Retirées</p>
    </div>

</div>

<br>

<h2>Visites et assignations</h2>

<div class="grid">

    <div class="card visites">
        <h2><?= count($visites) ?></h2>
        <p>Mois avec visites</p>
    </div>

    <div class="card assignations">
        <h2><?= $assignations ?></h2>
        <p>Assignations</p>
    </div>

</div>

<br>

<h2>Nombre par type de propriétés</h2>

<div class="grid">

    <div class="card maisons">
        <h2><?= $maisons ?></h2>
        <p>Maisons</p>
    </div>

    <div class="card villas">
        <h2><?= $villas ?></h2>
        <p>Villas</p>
    </div>

    <div class="card terrains">
        <h2><?= $terrains ?></h2>
        <p>Terrains</p>
    </div>

    <div class="card appartements">
        <h2><?= $appartements ?></h2>
        <p>Appartements</p>
    </div>

    <div class="card total">
        <h2><?= $total ?></h2>
        <p>Total propriétés</p>
    </div>

</div>

</div>
<?php include "footer.php"; ?>