<?php
session_start();
include "database.php";

$id = $_GET["id"] ?? null;

if(!$id){
    die("ID invalide");
}

/* ======================
   RÉCUPÉRATION PROPRIÉTÉ
====================== */
$stmt = $pdo->prepare("SELECT * FROM proprietes WHERE id=?");
$stmt->execute([$id]);
$propriete = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$propriete){
    die("Propriété introuvable");
}

/* ======================
   UPDATE
====================== */
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $titre = $_POST["titre"];
    $prix = $_POST["prix"];
    $description = $_POST["description"];

    // image actuelle
    $photo = $propriete["photo"];

    // si nouvelle image
    if (!empty($_FILES["photo"]["name"])) {

        $imageName = time() . "_" . $_FILES["photo"]["name"];
        $tmp = $_FILES["photo"]["tmp_name"];

        move_uploaded_file($tmp, "uploads/" . $imageName);

        $photo = $imageName;
    }

    $sql = "UPDATE proprietes
            SET titre=?, prix=?, description=?, photo=?
            WHERE id=?";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        $titre,
        $prix,
        $description,
        $photo,
        $id
    ]);

    header("Location: mes_propriete.php");
    exit();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier propriété</title>

<style>
body{
    font-family:Arial;
    background:#f4f6f9;
    padding:40px;
}

.form-box{
    width:500px;
    margin:auto;
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

h1{
    text-align:center;
    color:#1e3a8a;
    margin-bottom:20px;
}

input, textarea{
    width:100%;
    padding:10px;
    margin-top:5px;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:8px;
}

button{
    width:100%;
    padding:12px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#1e40af;
}

img{
    width:150px;
    border-radius:8px;
    margin-bottom:10px;
}


.form-box{
    width:90%;
    max-width:800px;
    margin:40px auto;
}
body{
    margin:0;
    padding:0;
}
</style>

</head>
<body>
    <?php include "header_bailleur.php"; ?>

<div class="form-box">

<h1>Modifier une propriété</h1>

<form method="POST" enctype="multipart/form-data">

    Titre <br>
    <input type="text" name="titre"
        value="<?= htmlspecialchars($propriete['titre']) ?>">

    Prix <br>
    <input type="number" name="prix"
        value="<?= $propriete['prix'] ?>">

    Description <br>
    <textarea name="description"><?= htmlspecialchars($propriete['description']) ?></textarea>

    <hr>

    <!-- IMAGE -->
    Image actuelle <br>
    <?php if(!empty($propriete['photo'])): ?>
        <img src="uploads/<?= htmlspecialchars($propriete['photo']) ?>">
    <?php endif; ?>

    <br>

    Changer l’image <br>
    <input type="file" name="photo">

    <br><br>

    <button type="submit">Enregistrer</button>

</form>

</div>

</body>
</html>
<?php include "footer.php"; ?>