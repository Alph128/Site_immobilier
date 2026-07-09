<?php
session_start();
include "database.php";

if (!isset($_SESSION["utilisateur"]) || $_SESSION["utilisateur"]["role"] != "agent") {
    header("Location: connection.php");
    exit();
}

$agent_id = $_SESSION["utilisateur"]["id"];

/*
|----------------------------------
| DEMANDES VALIDÉES
|----------------------------------
*/

$sql = "
    SELECT 
        dv.*,
        p.titre AS propriete_titre,
        p.photo,

        c.nom AS client_nom,
        c.prenom AS client_prenom,
        c.telephone

    FROM demandes_visite dv

    INNER JOIN proprietes p
        ON dv.propriete_id = p.id

    INNER JOIN utilisateurs c
        ON dv.client_id = c.id

    INNER JOIN assignations a
        ON a.client_id = dv.client_id

    WHERE a.agent_id = :agent_id
    AND dv.statut <> 'en_attente'

    ORDER BY dv.date_demande DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute(['agent_id' => $agent_id]);
$demandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Demandes traitées</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
}

main{
    padding-top:110px;
    max-width:1100px;
    margin:auto;
}

h1{
    text-align:center;
    color:#1e3a8a;
    margin-bottom:25px;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:20px;
}

.card{
    background:white;
    border-radius:12px;
    padding:15px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

.card img{
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:10px;
}

.card h3{
    margin:10px 0 5px;
    color:#111827;
}

.info{
    font-size:14px;
    color:#475569;
    margin:5px 0;
}

.badge{
    display:inline-block;
    padding:5px 10px;
    border-radius:20px;
    font-size:12px;
    background:#22c55e;
    color:white;
    margin-top:8px;
}
</style>

</head>

<body>

<?php include "header_agent.php"; ?>

<main>

<h1>Demandes de visite traitées</h1>

<div class="grid">

<?php if(count($demandes) > 0): ?>

    <?php foreach($demandes as $d): ?>

        <div class="card">

            <img src="uploads/<?= htmlspecialchars($d['photo']) ?>" alt="">

            <h3><?= htmlspecialchars($d['propriete_titre']) ?></h3>

            <p class="info">
     Client : <?= htmlspecialchars($d['client_nom']) ?>
    <?= htmlspecialchars($d['client_prenom']) ?>
</p>

            <p class="info">
                 Date de la visite : <?= htmlspecialchars($d['date_visite']) ?>
            </p>

            <p class="info">
                 Message : <?= htmlspecialchars($d['message']) ?>
            </p>

            <span class="badge">Acceptée</span>

        </div>

    <?php endforeach; ?>

<?php else: ?>

    <p style="text-align:center;">Aucune demande acceptée.</p>

<?php endif; ?>

</div>

</main>

<?php include "footer.php"; ?>

</body>
</html>