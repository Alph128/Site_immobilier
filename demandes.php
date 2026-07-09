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

$stmt = $pdo->prepare("
    SELECT *
    FROM proprietes
    WHERE statut = 'en_attente'
    ORDER BY date_publication DESC
");

$stmt->execute();

$proprietes = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "header_manager.php";
?>

<style>

body{
    background:#f4f6f9;
}

.container{
    width:95%;
    max-width:1400px;
    margin:30px auto;
}

.welcome-box{
    background:linear-gradient(135deg,#1e3a8a,#2563eb);
    color:white;
    padding:30px;
    border-radius:20px;
    margin-bottom:30px;
    box-shadow:0 10px 25px rgba(37,99,235,0.25);
}

.welcome-box h1{
    margin:0;
    font-size:35px;
}

.welcome-box p{
    margin-top:10px;
    opacity:0.9;
}

.section-title{
    color:#1e3a8a;
    margin-bottom:20px;
    font-size:30px;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(330px,1fr));
    gap:25px;
}

.card{
    background:white;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-8px);
}

.card img{
    width:100%;
    height:240px;
    object-fit:cover;
    transition:0.4s;
}

.card:hover img{
    transform:scale(1.05);
}

.content{
    padding:20px;
}

.content h3{
    color:#1e3a8a;
    margin-bottom:15px;
}

.content p{
    margin-bottom:10px;
    color:#444;
}

.price{
    font-size:22px;
    font-weight:bold;
    color:#2563eb;
    margin:15px 0;
}

.actions{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    margin-top:15px;
}

.btn{
    flex:1;
    min-width:120px;
    text-align:center;
    padding:10px;
    text-decoration:none;
    color:white;
    border-radius:8px;
    font-weight:bold;
    transition:0.25s;
}

.btn:hover{
    transform:translateY(-3px);
}

.details{
    background:#1e3a8a;
}

.valider{
    background:#16a34a;
}

.refuser{
    background:#dc2626;
}

.retirer{
    background:#ea580c;
}

.details:hover{
    box-shadow:0 8px 20px rgba(30,58,138,0.3);
}

.valider:hover{
    box-shadow:0 8px 20px rgba(22,163,74,0.3);
}

.refuser:hover{
    box-shadow:0 8px 20px rgba(220,38,38,0.3);
}

.retirer:hover{
    box-shadow:0 8px 20px rgba(234,88,12,0.3);
}

</style>

<div class="container">

<div class="welcome-box">

    <h1>
        Bonjour <?= htmlspecialchars($_SESSION["utilisateur"]["prenom"]); ?> 
    </h1>

    <p>
        Gérez les propriétés en attente de validation.
    </p>

</div>

<h2 class="section-title">
    Propriétés en attente
</h2>

<div class="cards">

<?php foreach($proprietes as $row): ?>

<div class="card">

    <a href="detail_manager.php?id=<?php echo $row['id']; ?>">
        <img
            src="uploads/<?php echo htmlspecialchars($row['photo']); ?>"
            alt=""
        >
    </a>

    <div class="content">

        <h3>
            <?php echo htmlspecialchars($row['titre']); ?>
        </h3>

        <p>
            <strong>Type :</strong>
            <?php echo htmlspecialchars($row['type']); ?>
        </p>

        <div class="price">
    <?= number_format($row['prix'],0,' ',' '); ?> FCFA
</div>

        <p>
            <strong>Zone :</strong>
            <?php echo htmlspecialchars($row['zone_geographique']); ?>
        </p>

        <p>
            <strong>Statut :</strong>
            <?php echo htmlspecialchars($row['statut']); ?>
        </p>

        <div class="actions">

    <a
        class="btn details"
        href="detail_manager.php?id=<?php echo $row['id']; ?>">
        Détails
    </a>

    <a
        class="btn valider"
        href="action_propriete.php?id=<?php echo $row['id']; ?>&action=publiee">
        Valider
    </a>

    <a
        class="btn refuser"
        href="action_propriete.php?id=<?php echo $row['id']; ?>&action=refusee">
        Refuser
    </a>

    <a
        class="btn retirer"
        href="action_propriete.php?id=<?php echo $row['id']; ?>&action=retiree">
        Retirer
    </a>

</div>

    </div>

</div>

<?php endforeach; ?>

</div>

</div>

<?php include "footer.php"; ?>