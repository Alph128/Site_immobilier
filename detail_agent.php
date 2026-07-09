<?php
session_start();
include "database.php";

if (!isset($_GET["id"])) {
    die("Propriété introuvable.");
}

$id = $_GET["id"];

/* =========================
   PROPRIÉTÉ
========================= */
$stmt = $pdo->prepare("SELECT * FROM proprietes WHERE id = ?");
$stmt->execute([$id]);

$propriete = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$propriete) {
    die("Propriété introuvable.");
}

/* =========================
   BAILLEUR (OPTIONNEL)
========================= */
$bailleur = null;

if (!empty($propriete["bailleur_id"])) {

    $stmtB = $pdo->prepare("
        SELECT nom, prenom, email, telephone
        FROM utilisateurs
        WHERE id = ?
    ");

    $stmtB->execute([$propriete["bailleur_id"]]);
    $bailleur = $stmtB->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Détail propriété</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#f5f5f5;
    padding-top:90px;
}

.container{
    width:85%;
    margin:40px auto;
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

.container img{
    width:100%;
    height:450px;
    object-fit:cover;
}

.content{
    padding:25px;
}

h1{
    margin:0 0 15px;
    color:#1e3a8a;
}

.info{
    margin:10px 0;
    font-size:16px;
    color:#333;
}

.price{
    font-size:22px;
    font-weight:bold;
    color:#F4C542;
    margin:15px 0;
}

.desc{
    margin-top:15px;
    line-height:1.6;
    color:#555;
}

.btn{
    display:inline-block;
    margin-top:20px;
    padding:12px 18px;
    background:#F4C542;
    color:#111;
    text-decoration:none;
    border-radius:6px;
    font-weight:bold;
}

.btn:hover{
    background:#eab308;
}

.bailleur-box{
    margin-top:30px;
    padding:15px;
    border-top:1px solid #ddd;
}
</style>

</head>

<body>

<?php include "header_agent.php"; ?>

<div class="container">

    <img src="uploads/<?= htmlspecialchars($propriete['photo']) ?>">

    <div class="content">

        <h1><?= htmlspecialchars($propriete["titre"]) ?></h1>

        <div class="info"><strong>Type :</strong> <?= htmlspecialchars($propriete["type"]) ?></div>
        <div class="info"><strong>Usage :</strong> <?= htmlspecialchars($propriete["usage_propriete"]) ?></div>
        <div class="info"><strong>Option :</strong> <?= htmlspecialchars($propriete["option_propriete"]) ?></div>
        <div class="info"><strong>Zone :</strong> <?= htmlspecialchars($propriete["zone_geographique"]) ?></div>
        <div class="info"><strong>Superficie :</strong> <?= htmlspecialchars($propriete["superficie"]) ?> m²</div>

        <div class="price">
            <?= number_format($propriete["prix"],0,' ',' ') ?> FCFA
        </div>

        <div class="desc">
            <?= nl2br(htmlspecialchars($propriete['description'])) ?>
        </div>

        <!-- BAILLEUR -->
        <?php if ($bailleur): ?>
            <div class="bailleur-box">
                <h2 style="color:#1e3a8a;">Informations du bailleur</h2>

                <p><strong>Nom :</strong> <?= htmlspecialchars($bailleur["nom"]) ?></p>
                <p><strong>Prénom :</strong> <?= htmlspecialchars($bailleur["prenom"]) ?></p>
                <p><strong>Téléphone :</strong> <?= htmlspecialchars($bailleur["telephone"]) ?></p>
                <p><strong>Email :</strong> <?= htmlspecialchars($bailleur["email"]) ?></p>
            </div>
        <?php else: ?>
            <p style="margin-top:30px;color:gray;">
                Aucun bailleur associé à cette propriété.
            </p>
        <?php endif; ?>

        <a class="btn" href="javascript:history.back()">Retour</a>

    </div>

</div>

<?php include "footer.php"; ?>

</body>
</html>