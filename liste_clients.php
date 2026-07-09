<?php

session_start();
require_once "database.php";
include "header_manager.php";

$stmt = $pdo->prepare("
    SELECT *
    FROM utilisateurs
    WHERE role = 'client'
");

$stmt->execute();

$clients = $stmt->fetchAll();

?>

<h1>Liste des clients</h1>

<table border="1" width="100%" cellpadding="10">

<tr>
    <th>Nom</th>
    <th>Prénom</th>
    <th>Email</th>
    <th>Téléphone</th>
    <th>Action</th>
</tr>

<?php
$agents = $pdo->query("
    SELECT * FROM utilisateurs WHERE role='agent'
")->fetchAll();
?>

<?php foreach($clients as $client): ?>

<tr>

    <td><?= htmlspecialchars($client['nom']) ?></td>
    <td><?= htmlspecialchars($client['prenom']) ?></td>
    <td><?= htmlspecialchars($client['email']) ?></td>
    <td><?= htmlspecialchars($client['telephone']) ?></td>

    <td>

        <form method="POST" action="assignation.php?client_id=<?= $client['id'] ?>">

            <select name="agent_id" required>
                <option value="">Choisir agent</option>

                <?php foreach($agents as $a): ?>
                    <option value="<?= $a['id'] ?>">
                        <?= htmlspecialchars($a['prenom']) ?> <?= htmlspecialchars($a['nom']) ?>
                    </option>
                <?php endforeach; ?>

            </select>

            <button type="submit" class="btn">
                Assigner
            </button>

        </form>

    </td>

</tr>

<?php endforeach; ?>

</table>