<?php
session_start();
include "database.php";

if (!isset($_GET["id"])) {
    die("Propriété introuvable.");
}

$id = $_GET["id"];

$sql = "SELECT * FROM proprietes WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$propriete = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$propriete) {
    die("Propriété introuvable.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Détail propriété</title>

<style>

/* GLOBAL */
body{
    margin:0;
    font-family:Arial;
    background:#f5f5f5;
    padding-top:90px;
}

/* CONTAINER */
.container{
    width:85%;
    margin:40px auto;
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 20px rgba(0,0,0,0.08);
}

/* IMAGE */
.container img{
    width:100%;
    height:450px;
    object-fit:cover;
}

/* CONTENT */
.content{
    padding:25px;
}

h1{
    margin:0 0 15px;
    color:#1e3a8a;
}

/* INFO BLOCK */
.info{
    margin:10px 0;
    font-size:16px;
    color:#333;
}

.info strong{
    color:#111;
}

/* PRICE */
.price{
    font-size:22px;
    font-weight:bold;
    color:#F4C542;
    margin:15px 0;
}

/* DESCRIPTION */
.desc{
    margin-top:15px;
    line-height:1.6;
    color:#555;
}

/* BUTTON */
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

/* BACK */
.back{
    display:inline-block;
    margin-top:10px;
    color:#2563eb;
    text-decoration:none;
}

.back:hover{
    text-decoration:underline;
}

</style>

</head>

<body>

<!-- HEADER -->
<?php include "header_bailleur.php"; ?>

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

        <a class="btn" href="javascript:history.back()">
            Retour
        </a>


    </div>

</div>

<!-- FOOTER -->
<?php include "footer.php"; ?>

</body>
</html>