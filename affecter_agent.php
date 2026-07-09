<?php

session_start();
require_once "database.php";
include "header_manager.php";

$client_id = $_GET["id"];

$stmt = $pdo->prepare("
    SELECT *
    FROM utilisateurs
    WHERE role='agent'
");

$stmt->execute();

$agents = $stmt->fetchAll();

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $agent_id = $_POST["agent_id"];

    $stmt = $pdo->prepare("
        UPDATE utilisateurs
        SET agent_id = ?
        WHERE id = ?
    ");

    $stmt->execute([
        $agent_id,
        $client_id
    ]);

    header("Location: liste_clients.php");
    exit();
}

?>

<h1>Affecter un client</h1>

<form method="POST">

<select name="agent_id">

<?php foreach($agents as $agent): ?>

<option value="<?= $agent['id'] ?>">

<?= $agent['nom'] ?>
<?= $agent['prenom'] ?>

</option>

<?php endforeach; ?>

</select>

<br><br>

<button type="submit">

Affecter

</button>

</form>