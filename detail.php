<?php
session_start();
include "database.php";

if (!isset($_GET["id"])) {
    die("Propriété introuvable.");
}

$id = $_GET["id"];

$sql = "SELECT * FROM proprietes WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);

$propriete = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$propriete) {
    die("Propriété introuvable.");
}
?>

<h1>Détails de la propriété</h1>

<img src="uploads/<?php echo $propriete['photo']; ?>" width="400"><br><br>

<p><strong>Type :</strong> <?php echo $propriete["type"]; ?></p>
<p><strong>Usage :</strong> <?php echo $propriete["usage_propriete"]; ?></p>
<p><strong>Option :</strong> <?php echo $propriete["option_propriete"]; ?></p>
<p><strong>Zone :</strong> <?php echo $propriete["zone_geographique"]; ?></p>
<p><strong>Superficie :</strong> <?php echo $propriete["superficie"]; ?> m²</p>
<p><strong>Prix :</strong> <?php echo $propriete["prix"]; ?> FCFA</p>
<p><strong>Description :</strong> <?php echo nl2br(htmlspecialchars($propriete['description'])); ?></p>

<a href="location.php">Retour</a>