<?php

session_start();
require_once "database.php";

if(
    !isset($_SESSION["utilisateur"])
    || $_SESSION["utilisateur"]["role"] != "manager"
){
    header("Location: connection.php");
    exit();
}

$id = $_GET["id"];

$stmt = $pdo->prepare("
    SELECT *
    FROM proprietes
    WHERE id = ?
");

$stmt->execute([$id]);

$propriete = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$propriete){
    die("Propriété introuvable");
}

include "header_manager.php";

?>

<style>

body{
    background:#f4f6f9;
}

.container{
    width:85%;
    margin:40px auto;
    background:white;
    padding:35px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

.container h1{
    text-align:center;
    color:#1e3a8a;
    margin-bottom:25px;
    font-size:36px;
}

.photo{
    width:100%;
    height:500px;
    object-fit:cover;
    border-radius:15px;
    display:block;
    margin:auto;
    transition:0.4s;
}

.photo:hover{
    transform:scale(1.01);
}

.info-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:20px;
    margin-top:30px;
}

.info-box{
    background:#f8fafc;
    padding:18px;
    border-radius:12px;
    border-left:5px solid #2563eb;
}

.info-box strong{
    display:block;
    margin-bottom:8px;
    color:#1e3a8a;
}

.description{
    margin-top:30px;
    background:#f8fafc;
    padding:20px;
    border-radius:12px;
    line-height:1.8;
}

.actions{
    margin-top:35px;
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:15px;
}

.btn{
    min-width:160px;
    text-align:center;
    padding:12px 20px;
    text-decoration:none;
    color:white;
    border-radius:10px;
    font-weight:bold;
    transition:0.3s;
}

.btn:hover{
    transform:translateY(-4px);
}

.valider{
    background:#16a34a;
}

.valider:hover{
    box-shadow:0 10px 20px rgba(22,163,74,0.3);
}

.refuser{
    background:#dc2626;
}

.refuser:hover{
    box-shadow:0 10px 20px rgba(220,38,38,0.3);
}

.retirer{
    background:#f59e0b;
}

.retirer:hover{
    box-shadow:0 10px 20px rgba(245,158,11,0.3);
}

.retour{
    background:#1e3a8a;
}

.retour:hover{
    box-shadow:0 10px 20px rgba(30,58,138,0.3);
}

</style>

<div class="container">

    <h1>
        <?php echo htmlspecialchars($propriete["titre"]); ?>
    </h1>

    <img
        src="uploads/<?php echo htmlspecialchars($propriete["photo"]); ?>"
        class="photo"
    >

    <br><br>

    <div class="info-grid">

        <div class="info-card">
            <strong>Type :</strong><br>
            <?= htmlspecialchars($propriete["type"]); ?>
        </div>

        <div class="info-card">
            <strong>Usage :</strong><br>
            <?= htmlspecialchars($propriete["usage_propriete"]); ?>
        </div>

        <div class="info-card">
            <strong>Option :</strong><br>
            <?= htmlspecialchars($propriete["option_propriete"]); ?>
        </div>

        <div class="info-card">
            <strong>Zone :</strong><br>
            <?= htmlspecialchars($propriete["zone_geographique"]); ?>
        </div>

        <div class="info-card">
            <strong>Superficie :</strong><br>
            <?= htmlspecialchars($propriete["superficie"]); ?> m²
        </div>

        <div class="info-card">
            <strong>Prix :</strong><br>
            <?= number_format($propriete["prix"],0,' ',' '); ?> FCFA
        </div>

        <div class="info-card">
            <strong>Statut :</strong><br>
            <?= htmlspecialchars($propriete["statut"]); ?>
        </div>
    </div>
    <div class="description">

    <h3>Description</h3>

    <p>
        <?= nl2br(htmlspecialchars($propriete["description"])); ?>
    </p>
        </div>

</div>

</div>
    <div class="actions">

<?php if($propriete['statut'] == 'en_attente'): ?>

    <a href="action_propriete.php?id=<?= $propriete['id']; ?>&action=publiee"
       class="btn valider">
       Valider
    </a>

    <a href="action_propriete.php?id=<?= $propriete['id']; ?>&action=refusee"
       class="btn refuser">
       Refuser
    </a>

    <a href="action_propriete.php?id=<?= $propriete['id']; ?>&action=retiree"
       class="btn retirer">
       Retirer
    </a>

<?php elseif($propriete['statut'] == 'publiee'): ?>

    <a href="action_propriete.php?id=<?= $propriete['id']; ?>&action=retiree"
       class="btn retirer">
       Retirer la publication
    </a>

    <a href="action_propriete.php?id=<?= $propriete['id']; ?>&action=refusee"
       class="btn refuser">
       Refuser
    </a>

<?php elseif($propriete['statut'] == 'refusee'): ?>

    <a href="action_propriete.php?id=<?= $propriete['id']; ?>&action=publiee"
       class="btn valider">
       Publier
    </a>

    <a href="action_propriete.php?id=<?= $propriete['id']; ?>&action=retiree"
       class="btn retirer">
       Retirer
    </a>

<?php elseif($propriete['statut'] == 'retiree'): ?>

    <a href="action_propriete.php?id=<?= $propriete['id']; ?>&action=publiee"
       class="btn valider">
       Republier
    </a>

    <a href="action_propriete.php?id=<?= $propriete['id']; ?>&action=refusee"
       class="btn refuser">
       Refuser
    </a>

<?php endif; ?>

    <a href="accueil_manager.php"
       class="btn retour">
       Retour
    </a>

</div>

<?php include "footer.php"; ?>