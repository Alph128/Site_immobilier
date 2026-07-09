<?php

session_start();

include "database.php";

if (
    !isset($_SESSION["utilisateur"])
    || $_SESSION["utilisateur"]["role"] != "client"
) {
    header("Location: connection.php");
    exit();
}

$type = $_GET['type'] ?? '';
$option = $_GET['option'] ?? '';

$sql = "
    SELECT *
    FROM proprietes
    WHERE statut = 'publiee'
";

$params = [];

if(!empty($type)){
    $sql .= " AND type = :type";
    $params['type'] = $type;
}

if(!empty($option)){
    $sql .= " AND option_propriete = :option";
    $params['option'] = $option;
}

$sql .= " ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$properties = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "header_client.php";

?>

<style>

h1{
    text-align:center;
    color:#1e3a8a;
    margin-top:30px;
    font-size:32px;
}

h2{
    text-align:center;
    color:#334155;
    margin-top:10px;
    margin-bottom:30px;
}

.grid{
    width:90%;
    margin:40px auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:25px;
}

.card{
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-6px);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
}

.content{
    padding:15px;
}

.content h3{
    color:#1e3a8a;
    margin-bottom:10px;
}

.content p{
    color:#555;
    margin-bottom:8px;
}

.price{
    color:#2563eb;
    font-size:18px;
    font-weight:bold;
    margin:10px 0;
}

.btn{
    display:inline-block;
    margin-top:10px;
    padding:10px 15px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    border-radius:6px;
    transition:0.3s;
}

.btn:hover{
    background:#1e3a8a;
}
.btn{
    display:inline-block;
    margin-top:10px;
    padding:10px 15px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    border-radius:6px;
    transition:0.3s;
}

.btn:hover{
    background:#1e3a8a;
    transform:translateY(-4px);
}
.btn:hover{
    background:#1e3a8a;
    transform:translateY(-4px);
    box-shadow:0 8px 20px rgba(37,99,235,0.4);
}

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

.filter-box form{
    display:flex;
    gap:15px;
    align-items:center;
}

.filter-box select{
    padding:10px 15px;
    border:2px solid #2563eb;
    border-radius:30px;
    outline:none;
    cursor:pointer;
}

</style>

<body>
<h2>
    Propriétés disponibles
</h2>
<div class="filter-box">

    <h3>Filtrer les propriétés</h3>

    <form method="GET">

        <select name="type">

            <option value="">Tous les types</option>

            <option value="Maison" <?= ($type=='Maison')?'selected':'' ?>>
                Maison
            </option>

            <option value="Villa" <?= ($type=='Villa')?'selected':'' ?>>
                Villa
            </option>

            <option value="Appartement" <?= ($type=='Appartement')?'selected':'' ?>>
                Appartement
            </option>

            <option value="Terrain" <?= ($type=='Terrain')?'selected':'' ?>>
                Terrain
            </option>

        </select>

        <select name="option">

            <option value="">Toutes les options</option>

            <option value="Location" <?= ($option=='Location')?'selected':'' ?>>
                Location
            </option>

            <option value="Vente" <?= ($option=='Vente')?'selected':'' ?>>
                Vente
            </option>

        </select>

        <button class="btn" type="submit">
            Filtrer
        </button>

    </form>

</div>

</form>

</div>

<div class="grid">

<?php foreach ($properties as $row): ?>

<div class="card">

    <img
        src="uploads/<?= htmlspecialchars($row['photo']); ?>"
        alt=""
    >

    <div class="content">

        <h3>
            <?= htmlspecialchars($row["titre"]); ?>
        </h3>

        <p>
            <strong>Type :</strong>
            <?= htmlspecialchars($row["type"]); ?>
        </p>

        <p class="price">
            <?= number_format($row["prix"], 0, ' ', ' '); ?> FCFA
        </p>

        <p>
            <strong>Zone :</strong>
            <?= htmlspecialchars($row["zone_geographique"]); ?>
        </p>

        <a
            href="propriete.php?id=<?= $row['id']; ?>"
            class="btn"
        >
            Voir plus
        </a>

    </div>

</div>

<?php endforeach; ?>

</div>

<?php include "footer.php"; ?>