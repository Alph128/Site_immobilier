<?php

session_start();
require_once "database.php";

include "header_manager.php";

// sécurité manager
if(
    !isset($_SESSION["utilisateur"]) ||
    $_SESSION["utilisateur"]["role"] != "manager"
){
    header("Location: connection.php");
    exit();
}

// ID bailleur
if(!isset($_GET['id']) || empty($_GET['id'])){
    die("Bailleur introuvable.");
}

$id = $_GET['id'];

/*
Récupérer bailleur
*/
$stmt = $pdo->prepare("
    SELECT *
    FROM utilisateurs
    WHERE id = ? AND role = 'bailleur'
");

$stmt->execute([$id]);

$bailleur = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$bailleur){
    die("Bailleur introuvable.");
}

/*
Récupérer propriétés du bailleur
*/
$proprietes = [];

if($pdo->query("SHOW TABLES LIKE 'propriete'")->rowCount() > 0){

    $req = $pdo->prepare("
        SELECT *
        FROM propriete
        WHERE bailleur_id = ?
    ");

    $req->execute([$id]);

    $proprietes = $req->fetchAll(PDO::FETCH_ASSOC);
}

?>

<style>

.container{
    width:90%;
    margin:30px auto;
}

.card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
    margin-bottom:20px;
}

h2{
    margin-bottom:10px;
}

.info{
    margin:8px 0;
}

.badge{
    background:#ff9800;
    color:white;
    padding:5px 10px;
    border-radius:5px;
}

/* GRID PROPRIÉTÉS */
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:15px;
}

.bien{
    border:1px solid #ddd;
    border-radius:10px;
    padding:15px;
    background:#fafafa;
}

.bien h3{
    margin:0 0 10px 0;
    color:#1e3a8a;
}

.empty{
    padding:10px;
    color:#666;
}

</style>

<div class="container">

<!-- INFO BAILLEUR -->
<div class="card">

    <h2>Détails Bailleur</h2>

    <div class="info"><b>Nom :</b> <?= htmlspecialchars($bailleur['nom']) ?></div>
    <div class="info"><b>Prénom :</b> <?= htmlspecialchars($bailleur['prenom']) ?></div>
    <div class="info"><b>Email :</b> <?= htmlspecialchars($bailleur['email']) ?></div>
    <div class="info"><b>Téléphone :</b> <?= htmlspecialchars($bailleur['telephone']) ?></div>
    <div class="info"><b>Identifiant :</b> <?= htmlspecialchars($bailleur['identifiant']) ?></div>

    <div class="info">
        <span class="badge">Bailleur</span>
    </div>

</div>

<!-- PROPRIÉTÉS -->
<div class="card">

    <h2>Propriétés immobilières</h2>

    <?php if(count($proprietes) > 0): ?>

        <div class="grid">

            <?php foreach($proprietes as $p): ?>

    <div class="bien">

        <!-- PHOTO -->
        <?php if(!empty($p['photo'])): ?>
            <img src="uploads/<?= htmlspecialchars($p['photo']) ?>" 
                 style="width:100%; height:180px; object-fit:cover; border-radius:8px;">
        <?php else: ?>
            <div style="width:100%; height:180px; background:#ddd; border-radius:8px;"></div>
        <?php endif; ?>

        <!-- TITRE -->
        <h3 style="margin-top:10px;">
            <?= htmlspecialchars($p['titre']) ?>
        </h3>

    </div>

<?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty">
            Aucun bien enregistré pour ce bailleur.
        </div>

    <?php endif; ?>

</div>

</div>