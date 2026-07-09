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

/* ---------------------------
   1. UTILISATEURS
---------------------------- */
$stmt = $pdo->prepare("
    SELECT *
    FROM utilisateurs
    WHERE role IN ('client', 'bailleur')
");
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* ---------------------------
   2. ASSIGNATIONS
---------------------------- */
$stmt2 = $pdo->prepare("
    SELECT client_id, bailleur_id
    FROM assignations
");
$stmt2->execute();
$assignations = $stmt2->fetchAll(PDO::FETCH_ASSOC);

/* ---------------------------
   3. TABLEAUX DE CONTRÔLE
---------------------------- */
$assignedClients = [];
$assignedBailleurs = [];

foreach ($assignations as $a) {

    if (!empty($a['client_id'])) {
        $assignedClients[] = $a['client_id'];
    }

    if (!empty($a['bailleur_id'])) {
        $assignedBailleurs[] = $a['bailleur_id'];
    }
}

?>

<style>

body{
    background:#f4f6f9;
}

.container{
    width:95%;
    margin:40px auto;
}

.container h1{
    color:#1e3a8a;
    margin-bottom:25px;
    text-align:center;
}

table{
    width:100%;
    border-collapse:collapse;
    background:white;
    border-radius:15px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,0.08);
}

th{
    background:#1e3a8a;
    color:white;
    padding:18px;
    font-size:15px;
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #e5e7eb;
}

tr:hover{
    background:#f8fafc;
}

.btn{
    display:inline-block;
    background:#2563eb;
    color:white;
    padding:10px 15px;
    border-radius:8px;
    text-decoration:none;
    transition:.3s;
    font-size:14px;
    font-weight:bold;
}

.btn:hover{
    transform:translateY(-3px);
    box-shadow:0 8px 20px rgba(37,99,235,.3);
}

.role{
    padding:7px 12px;
    border-radius:30px;
    color:white;
    font-size:13px;
    font-weight:bold;
}

.client{
    background:#2563eb;
}

.bailleur{
    background:#f59e0b;
}

.details-client,
.details-bailleur{
    text-decoration:none;
    font-weight:bold;
    transition:.3s;
}

.details-client{
    color:#2563eb;
}

.details-bailleur{
    color:#f59e0b;
}

.details-client:hover,
.details-bailleur:hover{
    opacity:.7;
}

@media(max-width:900px){

    table{
        font-size:13px;
    }

    th,
    td{
        padding:10px;
    }

    .btn{
        padding:8px 10px;
    }
}

</style>

<div class="container">

<h1>Liste des utilisateurs</h1>

<p style="
text-align:center;
margin-bottom:25px;
color:#64748b;
font-size:15px;">
<?= count($users); ?> utilisateurs enregistrés
</p>

<table>

<tr>
    <th>Nom</th>
    <th>Prénom</th>
    <th>Email</th>
    <th>Téléphone</th>
    <th>Rôle</th>
    <th>Action</th>
    <th>Détails</th>
</tr>

<?php foreach($users as $user): ?>

<tr>

    <td><?= htmlspecialchars($user['nom']); ?></td>
    <td><?= htmlspecialchars($user['prenom']); ?></td>
    <td><?= htmlspecialchars($user['email']); ?></td>
    <td><?= htmlspecialchars($user['telephone']); ?></td>

    <td>
        <?php if($user['role'] == 'client'): ?>
            <span class="role client">Client</span>
        <?php else: ?>
            <span class="role bailleur">Bailleur</span>
        <?php endif; ?>
    </td>

    <!-- ACTION -->
    <td>

    <?php if($user['role'] == 'client'): ?>

        <?php if(in_array($user['id'], $assignedClients)): ?>

    <a href="reaffecter.php?id=<?= $user['id']; ?>&type=client" class="btn">
        Réaffecter
    </a>

<?php else: ?>

    <a href="assignation.php?id=<?= $user['id']; ?>" class="btn">
        Affecter
    </a>

<?php endif; ?>

    <?php else: ?>

        <?php if(in_array($user['id'], $assignedClients)): ?>

    <a href="reaffecter.php?id=<?= $user['id']; ?>&type=client" class="btn">
        Réaffecter
    </a>

<?php else: ?>

    <a href="assignation.php?id=<?= $user['id']; ?>" class="btn">
        Affecter
    </a>

<?php endif; ?>

    <?php endif; ?>

    </td>

    <!-- DETAILS -->
    <td>

    <?php if($user['role'] == 'client'): ?>

        <a href="detail_client.php?id=<?= $user['id']; ?>"
           class="details-client">
            Voir détails
        </a>

    <?php else: ?>

        <a href="detail_bailleur.php?id=<?= $user['id']; ?>"
           class="details-bailleur">
            Voir détails
        </a>

    <?php endif; ?>

    </td>

</tr>

<?php endforeach; ?>

</table>

</div>

<?php include "footer.php"; ?>