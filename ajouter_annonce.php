<?php
session_start();
include "database.php";

if (!isset($_SESSION["utilisateur"]) || $_SESSION["utilisateur"]["role"] != "agent") {
    header("Location: connection.php");
    exit();
}

$agent_id = $_SESSION["utilisateur"]["id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titre = $_POST["titre"];
    $type = $_POST["type"];
    $usage = $_POST["usage_propriete"];
    $option = $_POST["option_propriete"];
    $zone = $_POST["zone_geographique"];
    $superficie = $_POST["superficie"];
    $prix = $_POST["prix"];
    $description = $_POST["description"];

    $photo = $_FILES["photo"]["name"] ?? null;
    $tmp = $_FILES["photo"]["tmp_name"] ?? null;

    if ($photo && $tmp) {
        move_uploaded_file($tmp, "uploads/" . $photo);
    }

    $sql = "INSERT INTO proprietes (
        agent_id, titre, type, usage_propriete,
        option_propriete, zone_geographique,
        superficie, prix, description, photo, statut
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'publiee'
    )";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        $agent_id,
        $titre,
        $type,
        $usage,
        $option,
        $zone,
        $superficie,
        $prix,
        $description,
        $photo
    ]);

    header("Location: accueil_agent.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter propriété</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#f4f6f9;
}

/* IMPORTANT POUR TON HEADER FIXE */
main{
    padding-top:110px;
}

form{
    max-width:650px;
    margin:auto;
    background:white;
    padding:25px;
    border-radius:12px;
}

label{
    display:block;
    margin-top:10px;
    font-weight:bold;
}

input,select,textarea{
    width:100%;
    padding:10px;
    margin-top:5px;
    border:1px solid #ccc;
    border-radius:8px;
}

button{
    width:100%;
    margin-top:15px;
    padding:12px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

h1{
    text-align: center;
    color: #1e3a8a;
    margin-bottom: 20px;
}

button:hover{
    background:#1e40af;
}
</style>

</head>

<body>

<?php include "header_agent.php"; ?>

<main>

<h1>Ajouter une propriété </h1>

<form method="POST" enctype="multipart/form-data">

    <label>Titre</label>
    <input type="text" name="titre" required>

    <label>Type</label>
    <select name="type">
        <option>Maison</option>
        <option>Villa</option>
        <option>Terrain</option>
        <option>Appartement</option>
    </select>

    <label>Usage</label>
    <select name="usage_propriete">
        <option>Résidence</option>
        <option>Bureau</option>
        <option>Commerce</option>
        <option>Agriculture</option>
    </select>

    <label>Option</label>
    <select name="option_propriete">
        <option>Location</option>
        <option>Vente</option>
    </select>

    <label>Zone</label>
    <input type="text" name="zone_geographique" required>

    <label>Superficie</label>
    <input type="number" name="superficie" required>

    <label>Prix</label>
    <input type="number" name="prix" required>

    <label>Description</label>
    <textarea name="description"></textarea>

    <label>Photo</label>
    <input type="file" name="photo">

    <button type="submit">Publier</button>

</form>

</main>

<?php include "footer.php"; ?>

</body>
</html>