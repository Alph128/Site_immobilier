<?php

session_start();
require_once "database.php";

if (
    !isset($_SESSION["utilisateur"]) ||
    $_SESSION["utilisateur"]["role"] !== "agent"
) {
    header("Location: connection.php");
    exit();
}

$agent_id = $_SESSION["utilisateur"]["id"];

/*
    🔥 1. ANNONCES DE L'AGENT (POSTÉES PAR LUI)
*/
$stmtAgent = $pdo->prepare("
    SELECT *
    FROM proprietes
    WHERE agent_id = ?
");

$stmtAgent->execute([$agent_id]);
$annoncesAgent = $stmtAgent->fetchAll(PDO::FETCH_ASSOC);

/*
    🔥 2. ANNONCES DES CLIENTS ASSIGNÉS
*/
$stmtClients = $pdo->prepare("
    SELECT p.*
    FROM proprietes p
    INNER JOIN assignations a ON a.client_id = p.client_id
    WHERE a.agent_id = ?
");

$stmtClients->execute([$agent_id]);
$annoncesClients = $stmtClients->fetchAll(PDO::FETCH_ASSOC);

/*
    🔥 3. ANNONCES DES BAILLEURS ASSIGNÉS
*/
$stmtBailleurs = $pdo->prepare("
    SELECT p.*
    FROM proprietes p
    INNER JOIN assignations a ON a.bailleur_id = p.bailleur_id
    WHERE a.agent_id = ?
");

$stmtBailleurs->execute([$agent_id]);
$annoncesBailleurs = $stmtBailleurs->fetchAll(PDO::FETCH_ASSOC);

include "header_agent.php";
?>

<style>

body{
    background:#f4f6f9;
    font-family:Arial;
}

.card{
    overflow:hidden;
}

.card img{
    display:block;
}

.card img{
    width:100%;
    height:200px;
    object-fit:cover;
    border-radius:8px;
    transition:0.35s ease;
}

/* 👇 HOVER IMAGE */
.card img:hover{
    transform: scale(1.08);
    filter: brightness(0.9);
}

/* option bonus : zoom fluide au survol de la card */
.card:hover img{
    transform: scale(1.08);
}

.container{
    width:95%;
    margin:30px auto;
}

h2{
    color:#1e3a8a;
    margin-top:30px;
}

.cards{
    display:flex;
    flex-wrap:wrap;
    gap:15px;
}

.card{
    width:300px;
    background:white;
    border-radius:10px;
    padding:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

.card img{
    width:100%;
    height:200px;
    object-fit:cover;
    border-radius:10px 10px 0 0;
}

.badge{
    display:inline-block;
    padding:5px 10px;
    border-radius:20px;
    color:white;
    font-size:12px;
}

.agent{background:#2563eb;}
.client{background:#16a34a;}
.bailleur{background:#9333ea;}

.title{
    font-weight:bold;
    margin:10px 0;
}

.price{
    color:#2563eb;
    font-weight:bold;
}
.badge-statut{
    display:inline-block;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
    color:white;
    margin-top:10px;
}

/* STATUTS */
.badge-status{
    display:inline-block;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
    color:white;
    margin-top:10px;
    transition:0.3s;
}

.badge-status:hover{
    transform:scale(1.05);
}

/* STATUTS */
.en_attente{ background:#f59e0b; }
.publiee{ background:#16a34a; }
.refusee{ background:#dc2626; }
.retiree{ background:#6b7280; }
</style>

<div class="container">

<!-- 🔵 ANNONCES AGENT -->
<h2>Mes annonces</h2>

<div class="cards">

<?php foreach($annoncesAgent as $a): ?>

<div class="card">

    <a href="detail_agent.php?id=<?= $a['id'] ?>">
    <img 
        src="uploads/<?= htmlspecialchars($a["photo"]) ?>" 
        alt="image annonce"
        style="width:100%; height:200px; object-fit:cover; border-radius:8px;"
    >
</a>

    <span class="badge agent">Agent</span>

    <div class="title">
        <?= htmlspecialchars($a["titre"]) ?>
    </div>

    <div class="price">
        <?= number_format($a["prix"],0,' ',' ') ?> FCFA
    </div>

    <span class="badge-status <?= $a['statut'] ?>">
        <?= htmlspecialchars($a['statut']) ?>
    </span>

</div>

<?php endforeach; ?>

</div>

<!-- 🟢 ANNONCES CLIENTS -->
<h2>Annonces de mes clients</h2>

<div class="cards">

<?php foreach($annoncesClients as $a): ?>

<div class="card">

    <a href="detail_agent.php?id=<?= $a['id'] ?>">
    <img 
        src="uploads/<?= htmlspecialchars($a["photo"]) ?>" 
        alt="image annonce"
        style="width:100%; height:200px; object-fit:cover; border-radius:8px;"
    >
</a>

    <span class="badge client">Client</span>

    <div class="title">
        <?= htmlspecialchars($a["titre"]) ?>
    </div>

    <div class="price">
        <?= number_format($a["prix"],0,' ',' ') ?> FCFA
    </div>



<?php $statut = $a["statut"]; ?>

<span class="badge-status <?= htmlspecialchars($statut) ?>">
    <?php
        if($statut == "en_attente") echo "En attente";
        elseif($statut == "publiee") echo "Publiée";
        elseif($statut == "refusee") echo "Refusée";
        elseif($statut == "retiree") echo "Retirée";
        else echo ucfirst($statut);
    ?>
</span>

</div>

<?php endforeach; ?>

</div>

<!-- 🟣 ANNONCES BAILLEURS -->
<div class="cards">

<?php foreach($annoncesBailleurs as $a): ?>

<div class="card">

    <a href="detail_agent.php?id=<?= $a['id'] ?>">
    <img 
        src="uploads/<?= htmlspecialchars($a["photo"]) ?>" 
        alt="image annonce"
        style="width:100%; height:200px; object-fit:cover; border-radius:8px;"
    >
</a>

    <span class="badge bailleur">Bailleur</span>

    <div class="title">
        <?= htmlspecialchars($a["titre"]) ?>
    </div>

    <div class="price">
        <?= number_format($a["prix"],0,' ',' ') ?> FCFA
    </div>

  

<?php $statut = $a["statut"]; ?>

<span class="badge-status <?= htmlspecialchars($statut) ?>">
    <?php
        if($statut == "en_attente") echo "En attente";
        elseif($statut == "publiee") echo "Publiée";
        elseif($statut == "refusee") echo "Refusée";
        elseif($statut == "retiree") echo "Retirée";
        else echo ucfirst($statut);
    ?>
</span>

</div>

<?php endforeach; ?>

</div>

</div>

</div>

<?php include "footer.php"; ?>