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
    FROM utilisateurs
    WHERE role = 'agent'
");

$stmt->execute();

$agents = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
    text-align:center;
    color:#1e3a8a;
    margin-bottom:15px;
}

.count{
    text-align:center;
    color:#64748b;
    margin-bottom:25px;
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
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #e5e7eb;
}

tr:hover{
    background:#f8fafc;
}

.badge{
    background:#16a34a;
    color:white;
    padding:7px 12px;
    border-radius:30px;
    font-size:13px;
    font-weight:bold;
}

.btn{
    display:inline-block;
    background:#2563eb;
    color:white;
    text-decoration:none;
    padding:10px 15px;
    border-radius:8px;
    font-weight:bold;
    transition:.3s;
}

.btn:hover{
    transform:translateY(-3px);
    box-shadow:0 8px 20px rgba(37,99,235,.3);
}

</style>

<div class="container">

<h1>Liste des agents</h1>
<p class="count">
    <?= count($agents); ?> agent(s) enregistré(s)
</p>

<table>

<tr>
    <th>Nom</th>
    <th>Prénom</th>
    <th>Email</th>
    <th>Téléphone</th>
    <th>Statut</th>
    <th>Action</th>
</tr>

<?php foreach($agents as $agent): ?>

<tr>

    <td><?php echo htmlspecialchars($agent['nom']); ?></td>
    <td><?php echo htmlspecialchars($agent['prenom']); ?></td>
    <td><?php echo htmlspecialchars($agent['email']); ?></td>
    <td><?php echo htmlspecialchars($agent['telephone']); ?></td>

    <td>
        <span class="badge">Agent</span>
    </td>

    <td>
        <a href="details_agent.php?id=<?php echo $agent['id']; ?>" class="btn">
            Voir détails
        </a>
    </td>

</tr>

<?php endforeach; ?>

</table>

</div>

<?php include "footer.php"; ?>