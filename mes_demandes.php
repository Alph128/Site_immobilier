<?php

session_start();
include "database.php";

if(
    !isset($_SESSION["utilisateur"]) ||
    $_SESSION["utilisateur"]["role"] != "client"
){
    header("Location: connection.php");
    exit();
}

$client_id = $_SESSION["utilisateur"]["id"];

$sql = "SELECT
            proprietes.*,
            demandes_visite.statut,
            demandes_visite.date_demande,
            demandes_visite.date_visite,
            demandes_visite.message
        FROM demandes_visite
        LEFT JOIN proprietes
        ON demandes_visite.propriete_id = proprietes.id
        WHERE demandes_visite.client_id = :client_id";

$stmt = $pdo->prepare($sql);
$stmt->execute(["client_id" => $client_id]);

$demandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

function formatStatut($statut) {

    $statuts = [
        "en_attente" => "En attente",
        "refusee"    => "Refusée",
        "validee"    => "Acceptée"
    ];

    return $statuts[$statut] ?? $statut;
}

include "header.php";
?>
<style>

.page-title{
    text-align:center;
    margin:30px 0;
    color:#1e3a8a;
}

.cards{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:20px;
    padding:20px;
}

.card{
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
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

.info{
    margin:8px 0;
}

.badge{
    display:inline-block;
    padding:8px 12px;
    border-radius:6px;
    font-weight:bold;
    margin-top:10px;
}

.en_attente{
    background:#facc15;
    color:#111;
}

.validee{
    background:#22c55e;
    color:white;
}

.refusee{
    background:#dc2626;
    color:white;
}

.btn{
    display:inline-block;
    margin-top:15px;
    padding:10px 15px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

</style>

<h1 class="page-title">
    Mes rendez-vous
</h1>

<div class="cards">

<?php foreach($demandes as $row): ?>

<div class="card">

    <img
        src="uploads/<?php echo htmlspecialchars($row['photo']); ?>"
        alt=""
    >

    <div class="card-content">

        <h2>
            <?php echo htmlspecialchars($row['titre']); ?>
        </h2>

        <div class="info">
            <strong>Prix :</strong>
            <?php echo number_format($row['prix'],0,' ',' '); ?> FCFA
        </div>

        <div class="info">
            <strong>Zone :</strong>
            <?php echo htmlspecialchars($row['zone_geographique']); ?>
        </div>

        <div class="badge <?php echo $row['statut']; ?>">
            <?php echo formatStatut($row['statut']); ?>
        </div>

        <div class="info">
            <strong>Date de demande :</strong>
            <?php echo $row['date_demande']; ?>
        </div>

        <?php if($row['statut'] == 'validee'): ?>

            <div class="info">
                <strong>Date du rendez-vous :</strong>
                <?php echo $row['date_visite']; ?>
            </div>

            <div class="info">
                <strong>Message de l'agent :</strong><br>
                <?php echo htmlspecialchars($row['message']); ?>
            </div>

        <?php endif; ?>

        <a
            href="voir_plus.php?id=<?php echo $row['id']; ?>"
            class="btn"
        >
            Voir propriété
        </a>

    </div>

</div>

<?php endforeach; ?>

</div>

<?php include "footer.php"; ?>