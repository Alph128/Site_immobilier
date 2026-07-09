<?php
session_start();
require_once "database.php";

$type = $_GET['type'] ?? null;

$sql = "
    SELECT *
    FROM proprietes
    WHERE statut = 'publiee'
    AND option_propriete = 'Vente'
";

$params = [];

if ($type) {
    $sql .= " AND type = :type";
    $params['type'] = $type;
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
<title>Vente</title>

<style>

/* GLOBAL */
body{
    margin:0;
    font-family:Arial;
    background:#f5f5f5;
    padding-top:90px;
}

/* HEADER SECTION */
.header-title{
    text-align:center;
    margin:20px 0;
    color:#1e3a8a;
}

/* FILTER */
.filter-box{
    width:90%;
    margin:20px auto;
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:white;
    padding:15px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

select{
    padding:10px 15px;
    border:2px solid #2563eb;
    border-radius:30px;
    outline:none;
    cursor:pointer;
}

/* GRID */
.grid{
    width:90%;
    margin:auto;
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
}

/* PRICE */
.price{
    margin-top:10px;
    font-size:18px;
    font-weight:bold;
    color:#F4C542;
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

<!-- HEADER GLOBAL -->
<?php include "header_index.php"; ?>

<h1 class="header-title"> Propriétés en vente</h1>

<!-- FILTRE -->
<div class="filter-box">

    <h3>Filtrer par type</h3>

    <form method="GET">
        <select name="type" onchange="this.form.submit()">

            <option value="">Tous les types</option>
            <option value="Maison" <?= ($type=='Maison')?'selected':'' ?>>Maison</option>
            <option value="Villa" <?= ($type=='Villa')?'selected':'' ?>>Villa</option>
            <option value="Appartement" <?= ($type=='Appartement')?'selected':'' ?>>Appartement</option>
            <option value="Terrain" <?= ($type=='Terrain')?'selected':'' ?>>Terrain</option>

        </select>
    </form>

</div>

<!-- GRID -->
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

            <a class="btn" href="detail_propriete.php?id=<?= $p['id'] ?>">
                Voir détails
            </a>

        </div>

    </div>

<?php endforeach; ?>

</div>

<!-- FOOTER -->
<?php include "footer.php"; ?>

</body>
</html>