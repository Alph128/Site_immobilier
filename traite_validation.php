<?php

session_start();
require_once "database.php";

include "header_agent.php";

// sécurité manager
if(
    !isset($_SESSION["utilisateur"]) ||
    $_SESSION["utilisateur"]["role"] != "agent"
){
    header("Location: connection.php");
    exit();
}

/*
PROPRIÉTÉS TRAITÉES
*/
$agent_id = $_SESSION["utilisateur"]["id"];

$stmt = $pdo->prepare("
    SELECT DISTINCT p.*
    FROM proprietes p
    LEFT JOIN assignations ac ON ac.client_id = p.client_id
    LEFT JOIN assignations ab ON ab.bailleur_id = p.bailleur_id
    WHERE 
        p.agent_id = :agent_id
        OR ac.agent_id = :agent_id
        OR ab.agent_id = :agent_id
    ORDER BY p.id DESC
");

$stmt->execute([
    "agent_id" => $agent_id
]);

$proprietes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<style>

.container{
    width:95%;
    max-width:1400px;
    margin:40px auto;
}

h1{
    text-align:center;
    color:#1e293b;
    margin-bottom:35px;
    font-size:32px;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:25px;
}

.card{
    background:#fff;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    transition:0.35s;
}

.card:hover{
    transform:translateY(-10px);
    box-shadow:0 20px 35px rgba(0,0,0,0.15);
}

.card img{
    width:100%;
    height:250px;
    object-fit:cover;
    transition:0.35s;
}

.card:hover img{
    transform:scale(1.05);
}

.card-content{
    padding:20px;
}

.card h3{
    margin-bottom:10px;
    color:#0f172a;
    font-size:22px;
}

.card p{
    margin:8px 0;
    color:#475569;
}

.statut{
    display:inline-block;
    margin-top:12px;
    padding:8px 15px;
    border-radius:30px;
    font-size:13px;
    font-weight:bold;
    text-transform:uppercase;
}

.statut.publiee{
    background:#dcfce7;
    color:#166534;
}

.statut.refusee{
    background:#fee2e2;
    color:#b91c1c;
}

.statut.retiree{
    background:#fef3c7;
    color:#92400e;
}

.actions{
    margin-top:20px;
    display:flex;
    justify-content:center;
    gap:12px;
    flex-wrap:wrap;
}

.btn{
    min-width:120px;
    text-align:center;
    text-decoration:none;
    color:white;
    padding:12px 18px;
    border-radius:10px;
    font-weight:bold;
    transition:0.3s;
}

.details{
    background:#1e3a8a;
}

.details:hover{
    background:#172554;
    transform:translateY(-3px);
}

.retirer{
    background:#dc2626;
}

.retirer:hover{
    background:#991b1b;
    transform:translateY(-3px);
}

.empty{
    text-align:center;
    background:white;
    padding:40px;
    border-radius:15px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
    font-size:18px;
    color:#64748b;
}

</style>

<div class="container">

<h1>Propriétés traitées</h1>

<?php if(count($proprietes) > 0): ?>

    <div class="grid">

        <?php foreach($proprietes as $p): ?>

            <div class="card">

                <!-- PHOTO -->
                <?php if(!empty($p['photo'])): ?>
                    <img src="uploads/<?= htmlspecialchars($p['photo']) ?>" alt="">
                <?php else: ?>
                    <div style="height:180px;background:#ddd;border-radius:8px;"></div>
                <?php endif; ?>
                    <div class="card-content">

                <!-- TITRE -->
                <h3><?= htmlspecialchars($p['titre']) ?></h3>

                <p>
    <span class="statut <?= htmlspecialchars($p['statut']) ?>">
</p>

<div class="actions">

    <a
        href="detail_agent.php?id=<?= $p['id'] ?>"
        class="btn details"
    >
        Détails
    </a>

    <?php if($p['statut'] != 'retiree'): ?>

       
        </div>
    <?php endif; ?>

</div>


            </div>

        <?php endforeach; ?>

    </div>

<?php else: ?>

    <div class="empty">
        Aucune propriété traitée pour le moment.
    </div>

<?php endif; ?>

</div>