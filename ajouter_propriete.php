<?php

session_start();

include "database.php";

if (
    !isset($_SESSION["utilisateur"]) ||
    $_SESSION["utilisateur"]["role"] !== "bailleur"
) {

    header("Location: accueil_bailleur.php");

    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titre = $_POST["titre"] ?? null;
    $type = $_POST["type"] ?? null;
    $usage_propriete = $_POST["usage_propriete"] ?? null;
    $option_propriete = $_POST["option_propriete"] ?? null;
    $zone_geographique = $_POST["zone_geographique"] ?? null;
    $superficie = $_POST["superficie"] ?? null;
    $prix = $_POST["prix"] ?? null;
    $description = $_POST["description"] ?? null;
    

$photo = $_FILES["photo"]["name"] ?? null;
$tmp_photo = $_FILES["photo"]["tmp_name"] ?? null;

if ($photo && $tmp_photo) {
    move_uploaded_file($tmp_photo, "uploads/" . $photo);
}

$bailleur_id = $_SESSION["utilisateur"]["id"];

    $sql = "INSERT INTO proprietes (
    bailleur_id,
    titre,
    type,
    usage_propriete,
    option_propriete,
    zone_geographique,
    superficie,
    prix,
    description,
    photo
    
)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    $bailleur_id,
    $titre,
    $type,
    $usage_propriete,
    $option_propriete,
    $zone_geographique,
    $superficie,
    $prix,
    $description,
    $photo,
    
]);


    header("Location: mes_propriete.php");

    exit();
}
include "header_bailleur.php";
?>

<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Ajouter propriété</title>

</head>
<style>
body{
    margin:0;
    font-family:Arial, Helvetica, sans-serif;
    background:#f4f6f9;
    padding-top:110px; /* pour laisser place au header */
}

/* TITRE */
h1{
    text-align:center;
    color:#1e3a8a;
    margin:25px 0;
}

/* FORMULAIRE */
form{
    max-width:700px;
    margin:0 auto 40px auto;
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

/* LABEL */
label{
    display:block;
    margin-top:12px;
    margin-bottom:6px;
    font-weight:bold;
    color:#334155;
}

/* INPUTS */
input,
select,
textarea{
    width:100%;
    padding:10px;
    border:1px solid #cbd5e1;
    border-radius:8px;
    outline:none;
    transition:0.2s;
    font-size:14px;
}

/* focus */
input:focus,
select:focus,
textarea:focus{
    border-color:#2563eb;
    box-shadow:0 0 0 3px rgba(37,99,235,0.2);
}

/* textarea */
textarea{
    resize:none;
    height:120px;
}

/* bouton */
button{
    width:100%;
    margin-top:20px;
    padding:12px;
    border:none;
    border-radius:10px;
    background:#2563eb;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
    font-size:16px;
}

button:hover{
    background:#1e40af;
    transform:translateY(-2px);
}

/* petit effet groupe (optionnel) */
br{
    display:none;
}

/* spacing propre entre champs */
form label + select,
form label + input,
form label + textarea{
    margin-bottom:10px;
}

/* responsive */
@media (max-width:700px){
    form{
        margin:10px;
        padding:20px;
    }
}
</style>
<body>
<?php include "header_bailleur.php"; ?>
<h1>Ajouter une propriété</h1>

<form
    method="POST"
    enctype="multipart/form-data"

> 
    <label>Type</label>

    <select name="type" required>
    <option value="maison">Maison</option>
    <option value="villa">Villa</option>
    <option value="terrain">Terrain</option>
    <option value="appartement">Appartement</option>
</select>
     <br><br>
    <label>Usage</label>

<select name="usage_propriete" required>
    <option value="residence">Résidence</option>
    <option value="bureau">Bureau</option>
    <option value="commerce">Commerce</option>
    <option value="agriculture">Agriculture</option>
</select>

    <br><br>
    <label>Option</label>
    <select name="option_propriete" required>
    <option value="location">Location</option>
    <option value="vente">Vente</option>
</select>
 <br><br>

 <label>Titre</label>
<br>
<input
    type="text"
    name="titre"
    required
><br><br>

 <label>Zone géographique</label><br>

    <input
        type="text"
        name="zone_geographique"
        required
    >
    <br><br>

<label>Superficie</label><br>

<input 
    type="number" 
    name="superficie" 
    step="0.01"
    required
>

    <br><br>
    <label>Prix</label><br>

    <input
        type="number"
        name="prix"
        required
    >

    <br><br>

    <label>Description</label><br>

    <textarea
        name="description"
        required
    ></textarea>

    <br><br>

    <label>Photo</label><br>

    <input
        type="file"
        name="photo"
        required
    >

    <br><br>

    <button type="submit">
        Publier
    </button>

</form>
<?php include "footer.php"; ?>
</body>

</html>