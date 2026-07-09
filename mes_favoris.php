<?php

session_start();

include "database.php";

if(
    !isset($_SESSION["utilisateur"])
    || $_SESSION["utilisateur"]["role"] != "client"
){

    header("Location: mes_demandes.php");

    exit();
}

$client_id = $_SESSION["utilisateur"]["id"];

$sql = "SELECT

            proprietes.*

        FROM favoris

        INNER JOIN proprietes

        ON favoris.propriete_id = proprietes.id

        WHERE favoris.client_id = :client_id";

$stmt = $pdo->prepare($sql);

$stmt->execute([

    "client_id" => $client_id
]);

$favoris = $stmt->fetchAll(PDO::FETCH_ASSOC);

include "header.php";

?>

<style>

.page-title{

    text-align:center;

    margin:30px 0;

    color:#1e3a8a;
}

.cards{

    display:flex;

    flex-wrap:wrap;

    gap:20px;

    justify-content:center;

    padding:20px;
}

.card{

    width:320px;

    background:white;

    border-radius:12px;

    overflow:hidden;

    box-shadow:0 5px 15px rgba(0,0,0,0.2);

    transition:0.3s;
}

.card:hover{

    transform:translateY(-5px);
}

.card img{

    width:100%;

    height:220px;

    object-fit:cover;
}

.card-content{

    padding:20px;
}

.card-content h2{

    color:#1e3a8a;

    margin-bottom:10px;
}

.btn{

    display:inline-block;

    margin-top:15px;

    padding:10px 15px;

    background:#2563eb;

    color:white;

    text-decoration:none;

    border-radius:6px;

    transition:0.3s;
}

.btn-remove{
    background:#dc2626;
    margin-left:10px;
}

.btn-remove:hover{
    background:#b91c1c;
}

.btn:hover{

    background:#1d4ed8;
}

</style>

<h1 class="page-title">

Mes favoris

</h1>

<div class="cards">

<?php foreach ($favoris as $row): ?>

<div class="card">

    <img
        src="uploads/<?php echo $row['photo']; ?>"
    >

    <div class="card-content">

        <h2>

            <?php echo $row["titre"]; ?>

        </h2>

        <p>

            <strong>Prix :</strong>

            <?php echo $row["prix"]; ?>

            FCFA

        </p>

        <p>

            <strong>Zone :</strong>

            <?php echo $row["zone_geographique"]; ?>

        </p>

        <a

            href="details_favoris.php?id=<?php echo $row['id']; ?>"

            class="btn"

        >

            Voir plus

        </a>

        <a
    href="retirer_favori.php?id=<?= $row['id']; ?>"
    class="btn btn-remove"
>
    Retirer
</a>

    </div>

</div>

<?php endforeach; ?>

</div>

<?php include "footer.php"; ?>