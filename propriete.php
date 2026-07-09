<?php

session_start();

include "database.php";

if (!isset($_GET["id"])) {

    header("Location: accueil_client.php");

    exit();
}

$id = $_GET["id"];

$sql = "
SELECT
    proprietes.*,

    bailleur.nom AS nom_bailleur,
    bailleur.prenom AS prenom_bailleur,
    bailleur.telephone AS telephone_bailleur,
    bailleur.email AS email_bailleur,

    agent.nom AS nom_agent,
    agent.prenom AS prenom_agent,
    agent.telephone AS telephone_agent,
    agent.email AS email_agent

FROM proprietes

LEFT JOIN utilisateurs AS bailleur
ON proprietes.bailleur_id = bailleur.id

LEFT JOIN utilisateurs AS agent
ON proprietes.agent_id = agent.id

WHERE proprietes.id = :id
";

$stmt = $pdo->prepare($sql);

$stmt->execute([

    "id" => $id
]);

$proprietes = $stmt->fetch(PDO::FETCH_ASSOC);

include "header.php";
?>
<style>

.detail-card{
    width:90%;
    max-width:1200px;
    margin:30px auto;
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

.detail-card img{
    width:100%;
    height:500px;
    object-fit:cover;
}

.detail-content{
    padding:25px;
}

.detail-content h1{
    color:#1e3a8a;
    margin-bottom:20px;
}

.info-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:15px;
    margin-bottom:25px;
}

.info-box{
    background:#f8fafc;
    padding:15px;
    border-radius:10px;
}

.price{
    font-size:28px;
    font-weight:bold;
    color:#2563eb;
    margin:20px 0;
}

.owner-box{
    background:#eff6ff;
    padding:20px;
    border-radius:10px;
    margin-top:25px;
}

.actions{
    margin-top:25px;
    display:flex;
    gap:15px;
    flex-wrap:wrap;
}

.btn{
    display:inline-block;
    padding:12px 20px;
    text-decoration:none;
    color:white;
    border-radius:8px;
    transition:0.3s;
    font-weight:bold;
}

.btn-favori{
    background:#f59e0b;
}

.btn-rdv{
    background:#2563eb;
}

.btn:hover{
    transform:translateY(-4px);
}

.btn-favori:hover{
    background:#d97706;
}

.btn-rdv:hover{
    background:#1e3a8a;
}

</style>
<div class="detail-card">

    <img
        src="uploads/<?php echo htmlspecialchars($proprietes['photo']); ?>"
        alt=""
    >

    <div class="detail-content">

        <h1>
            <?php echo htmlspecialchars($proprietes["titre"]); ?>
        </h1>

        <div class="price">
            <?php echo number_format($proprietes["prix"],0,' ',' '); ?>
            FCFA
        </div>

        <div class="info-grid">

            <div class="info-box">
                <strong>Type :</strong><br>
                <?php echo htmlspecialchars($proprietes["type"]); ?>
            </div>

            <div class="info-box">
                <strong>Usage :</strong><br>
                <?php echo htmlspecialchars($proprietes["usage_propriete"]); ?>
            </div>

            <div class="info-box">
                <strong>Option :</strong><br>
                <?php echo htmlspecialchars($proprietes["option_propriete"]); ?>
            </div>

            <div class="info-box">
                <strong>Zone :</strong><br>
                <?php echo htmlspecialchars($proprietes["zone_geographique"]); ?>
            </div>

            <div class="info-box">
                <strong>Superficie :</strong><br>
                <?php echo htmlspecialchars($proprietes["superficie"]); ?> m²
            </div>

        </div>

        <h2>Description</h2>

        <p>
            <?php echo nl2br(htmlspecialchars($proprietes["description"])); ?>
        </p>

        <div class="owner-box">

            <div class="owner-box">

    <div class="owner-box">

<?php if (!empty($proprietes["agent_id"])): ?>

    <h2>Informations du bailleur</h2>

    <p>
        <strong>Nom :</strong>
        <?= htmlspecialchars($proprietes["nom_agent"]); ?>
        <?= htmlspecialchars($proprietes["prenom_agent"]); ?>
    </p>

    <p>
        <strong>Téléphone :</strong>
        <?= htmlspecialchars($proprietes["telephone_agent"]); ?>
    </p>

    <p>
        <strong>Email :</strong>
        <?= htmlspecialchars($proprietes["email_agent"]); ?>
    </p>

<?php else: ?>

    <h2>Informations du bailleur</h2>

    <p>
        <strong>Nom :</strong>
        <?= htmlspecialchars($proprietes["nom_bailleur"]); ?>
        <?= htmlspecialchars($proprietes["prenom_bailleur"]); ?>
    </p>

    <p>
        <strong>Téléphone :</strong>
        <?= htmlspecialchars($proprietes["telephone_bailleur"]); ?>
    </p>

    <p>
        <strong>Email :</strong>
        <?= htmlspecialchars($proprietes["email_bailleur"]); ?>
    </p>

<?php endif; ?>

</div>

        <div class="actions">

            <a
                class="btn btn-favori"
                href="ajouter_favoris.php?id=<?php echo $proprietes['id']; ?>"
            >
                 Ajouter aux favoris
            </a>

            <a
                class="btn btn-rdv"
                href="prendre_rendez_vous.php?id=<?php echo $proprietes['id']; ?>"
            >
                 Prendre rendez-vous
            </a>

        </div>

    </div>

</div>

<?php include "footer.php"; ?>