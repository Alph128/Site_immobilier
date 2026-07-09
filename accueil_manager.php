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

include "header_manager.php";

$stmt = $pdo->prepare("
    SELECT *
    FROM proprietes
    WHERE statut = 'publiee'
    ORDER BY id DESC
");

$stmt->execute();

$proprietes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<style>

.container{
    width:95%;
    margin:30px auto;
}

h1{
    margin-bottom:20px;
    color:#1e3a8a;
}

.cards{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
}

.card{
    width:320px;
    background:white;
    border-radius:10px;
    overflow:hidden;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-8px);
    box-shadow:0 15px 25px rgba(0,0,0,0.2);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
    transition:0.3s;
}

.card:hover img{
    transform:scale(1.05);
}

.content{
    padding:15px;
}

.statut{
    display:inline-block;
    background:#16a34a;
    color:white;
    padding:5px 10px;
    border-radius:5px;
    margin-bottom:10px;
}

.btn{
    display:inline-block;
    padding:8px 12px;
    text-decoration:none;
    color:white;
    border-radius:5px;
    margin-top:10px;
}

.details{
    background:#1e3a8a;
}

.retirer{
    background:#dc2626;
}

</style>

<div class="container">

<h1>Propriétés publiées</h1>

<div class="cards">

<?php foreach($proprietes as $p): ?>

<div class="card">

    <?php if(!empty($p['photo'])): ?>

        <img
            src="uploads/<?php echo htmlspecialchars($p['photo']); ?>"
            alt=""
        >

    <?php endif; ?>

    <div class="content">

        <span class="statut">
            Publiée
        </span>

        <h3>
            <?php echo htmlspecialchars($p['titre']); ?>
        </h3>

        <p>
            <strong>Type :</strong>
            <?php echo htmlspecialchars($p['type']); ?>
        </p>

        <p>
            <strong>Prix :</strong>
            <?php echo number_format($p['prix'],0,' ',' '); ?>
            FCFA
        </p>

        <a
            href="details.php?id=<?php echo $p['id']; ?>"
            class="btn details"
        >
            Voir détails
        </a>

        <a
            href="action_propriete.php?id=<?php echo $p['id']; ?>&action=retiree"
            class="btn retirer"
            onclick="return confirm('Retirer cette propriété ?');"
        >
            Retirer
        </a>

    </div>

</div>

<?php endforeach; ?>

</div>

</div>

<?php include "footer.php"; ?>