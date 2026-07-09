<?php
session_start();
require_once "database.php";

$stmt = $pdo->prepare("
    SELECT *
    FROM proprietes
    WHERE statut = 'publiee'
    AND type = 'Maison'
    ORDER BY date_publication DESC
");

$stmt->execute();
$proprietes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Maisons</title>

<style>

/* RESET GLOBAL */
body{
    margin:0;
    font-family:Arial;
    background:#f5f5f5;
    padding-top:90px; /* IMPORTANT pour header fixed */
}

/* CONTAINER */
.container{
    width:90%;
    margin:40px auto;
}

/* TITLE */
h1{
    text-align:center;
    margin:20px 0 40px;
    color:#1e3a8a;
}

/* GRID */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:25px;
}

/* CARD */
.card{
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    transition:0.3s;
    position:relative;
}

.card:hover{
    transform:translateY(-10px);
}

/* IMAGE */
.card img{
    width:100%;
    height:220px;
    object-fit:cover;
    transition:0.4s;
}

.card:hover img{
    transform:scale(1.05);
}

/* CONTENT */
.content{
    padding:15px;
}

.content h3{
    margin:0;
    color:#111;
}

.content p{
    color:#666;
    margin:5px 0;
}

/* PRICE */
.price{
    margin-top:10px;
    font-size:18px;
    font-weight:bold;
    color:#F4C542;
}

/* BADGE */
.badge{
    position:absolute;
    top:10px;
    left:10px;
    background:#1e3a8a;
    color:white;
    padding:5px 10px;
    font-size:12px;
    border-radius:5px;
}

/* BUTTON */
.btn{
    display:inline-block;
    margin-top:10px;
    padding:10px 14px;
    background:#F4C542;
    color:#111;
    text-decoration:none;
    border-radius:6px;
    font-weight:bold;
}

.btn:hover{
    background:#eab308;
}

</style>

</head>

<body>

<!-- HEADER -->
<?php include "header_index.php"; ?>

<h1> Maisons disponibles</h1>

<div class="container">

    <div class="grid">

        <?php foreach($proprietes as $p): ?>

            <div class="card">

                <div class="badge">Maison</div>

                <img src="uploads/<?= htmlspecialchars($p['photo']) ?>">

                <div class="content">

                    <h3><?= htmlspecialchars($p['titre']) ?></h3>

                    <p><?= htmlspecialchars($p['zone_geographique']) ?></p>

                    <div class="price">
                        <?= number_format($p['prix'],0,' ',' ') ?> FCFA
                    </div>

                    <a class="btn" href="detail_propriete.php?id=<?= $p['id'] ?>">
                        Voir détails
                    </a>

                </div>

            </div>

        <?php endforeach; ?>

    </div>

</div>

<!-- FOOTER -->
<?php include "footer.php"; ?>

</body>
</html>