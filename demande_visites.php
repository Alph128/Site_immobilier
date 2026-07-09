<?php
session_start();
include "database.php";

if(
    !isset($_SESSION["utilisateur"]) ||
    $_SESSION["utilisateur"]["role"] != "agent"
){
    header("Location: connection.php");
    exit();
}

/*
    🔥 RECUP DEMANDES
*/
$stmt = $pdo->prepare("
    SELECT
        d.*,
        p.titre,
        p.photo,
        u.nom,
        u.prenom,
        u.telephone
    FROM demandes_visite d

    INNER JOIN proprietes p
        ON d.propriete_id = p.id

    INNER JOIN utilisateurs u
        ON d.client_id = u.id

    INNER JOIN assignations a
        ON a.client_id = d.client_id

    WHERE a.agent_id = :agent_id
    AND d.statut = 'en_attente'

    ORDER BY d.date_demande DESC
");

$stmt->execute([
    "agent_id" => $_SESSION["utilisateur"]["id"]
]);

$demandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*
    🔥 HEADER AGENT
*/
include "header_agent.php";
?>

<style>

.container{
    width:92%;
    margin:30px auto;
}

h1{
    text-align:center;
    margin-bottom:30px;
    color:#1e3a8a;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
    gap:20px;
}

/* CARD */
.card{
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-5px);
}

.card img{
    width:100%;
    height:200px;
    object-fit:cover;
}

.card-body{
    padding:15px;
}

.info{
    margin:6px 0;
    color:#444;
}

form{
    margin-top:10px;
    display:flex;
    flex-direction:column;
    gap:8px;
}

input, textarea{
    padding:8px;
    border:1px solid #ccc;
    border-radius:6px;
}

.actions{
    display:flex;
    gap:10px;
}

.btn{
    padding:10px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    color:white;
    font-weight:bold;
}

.valider{background:#2563eb;}
.refuser{background:#dc2626;}

</style>

<div class="container">

<h1>Demandes de visites</h1>

<div class="grid">

<?php foreach($demandes as $d): ?>

<div class="card">

    <img src="uploads/<?= htmlspecialchars($d['photo']) ?>">

    <div class="card-body">

        <h3><?= htmlspecialchars($d['titre']) ?></h3>

        <div class="info">
            <strong>Client :</strong>
            <?= htmlspecialchars($d['nom']) ?>
            <?= htmlspecialchars($d['prenom']) ?>
        </div>

        <div class="info">
            <strong>Téléphone :</strong>
            <?= htmlspecialchars($d['telephone']) ?>
        </div>

        <div class="info">
            <strong>Date demande :</strong>
            <?= $d['date_demande'] ?>
        </div>

        <div class="info">
            <strong>Statut :</strong>
            <?= $d['statut'] ?>
        </div>

        <form method="POST" action="traiter_demande.php">

            <input type="hidden" name="id" value="<?= $d['id'] ?>">

            <input type="datetime-local" name="date_visite" required>

            <textarea name="message" placeholder="Message au client" required></textarea>

            <div class="actions">

                <button class="btn valider" name="action" value="valider">
                    Valider
                </button>

                <button class="btn refuser" name="action" value="refuser">
                    Refuser
                </button>

            </div>

        </form>

    </div>

</div>

<?php endforeach; ?>

</div>

</div>

<?php include "footer.php"; ?>