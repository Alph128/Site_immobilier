<?php

session_start();
require_once "database.php";

include "header_manager.php";

$type = $_GET['type'] ?? null;
$option = $_GET['option'] ?? null;

$sql = "SELECT * FROM proprietes WHERE statut = 'publiee'";
$params = [];

if($type){
    $sql .= " AND type = ?";
    $params[] = $type;
}

if($option){
    $sql .= " AND option_propriete = ?";
    $params[] = $option;
}

$sql .= " ORDER BY date_publication DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$proprietes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Propriétés</title>

<style>

.container{
    width:90%;
    margin:30px auto;
}

.title{
    text-align:center;
    margin:20px 0;
    font-size:32px;
    color:#1e3a8a;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
    gap:20px;
}

.card{
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.content{
    padding:15px;
}

.price{
    color:#2563eb;
    font-weight:bold;
    margin-top:10px;
}

.badge{
    display:inline-block;
    margin-top:5px;
    padding:5px 10px;
    background:#dc2626;
    color:white;
    border-radius:5px;
    font-size:12px;
}

</style>

</head>
<body>

<div class="container">

<h1 class="title">
    Propriétés disponibles
</h1>

<div class="grid">

<?php foreach($proprietes as $p): ?>

    <div class="card">

        <img src="uploads/<?= htmlspecialchars($p['photo']) ?>">

        <div class="content">

            <h3><?= htmlspecialchars($p['titre']) ?></h3>

            <p><?= htmlspecialchars($p['zone_geographique']) ?></p>

            <div class="price">
                <?= number_format($p['prix'],0,' ',' ') ?> FCFA
            </div>

            <span class="badge">
                <?= htmlspecialchars($p['type']) ?>
            </span>

        </div>

    </div>

<?php endforeach; ?>

</div>

</div>

</body>
</html>