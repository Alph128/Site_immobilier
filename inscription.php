<?php

session_start();

require_once 'database.php';

$message = "";

if(isset($_POST['inscription'])){

    $nom = htmlspecialchars($_POST['nom']);

    $prenom = htmlspecialchars($_POST['prenom']);

    $identifiant = htmlspecialchars($_POST['identifiant']);

    $email = htmlspecialchars($_POST['email']);

    $telephone = htmlspecialchars($_POST['telephone']);

    $role = htmlspecialchars($_POST['role']);

    $mot_de_passe = password_hash(

        $_POST['mot_de_passe'],

        PASSWORD_DEFAULT
    );

    $verification = $pdo->prepare("

        SELECT * FROM utilisateurs

        WHERE email = ?

    ");

    $verification->execute([$email]);

    if($verification->rowCount() > 0){

        $message = "Cet email existe déjà.";

    }else{

        $requete = $pdo->prepare("

            INSERT INTO utilisateurs(

                nom,
                prenom,
                identifiant,
                email,
                telephone,
                mot_de_passe,
                role

            )

            VALUES(?,?,?,?,?,?,?)

        ");

        $requete->execute([

            $nom,
            $prenom,
            $identifiant,
            $email,
            $telephone,
            $mot_de_passe,
            $role
        ]);

        $_SESSION['utilisateur'] = [

            "id" => $pdo->lastInsertId(),

            "nom" => $nom,

            "prenom" => $prenom,

            "identifiant" => $identifiant,

            "role" => $role
        ];

        if($role == "client"){

            header("Location: accueil_client.php");

            exit();

        }elseif($role == "bailleur"){

            header("Location: mes_propriete.php");

            exit();
        }
    }
}
?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0"
>

<title>Inscription - Faso Zaaka</title>

<style>

*{

    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{

    min-height:100vh;

    display:flex;
    flex-direction:column;

    background:
    linear-gradient(rgba(0,0,0,0.5),
    rgba(0,0,0,0.5)),
    url('creation-site-immobilier-saphir.jpg');

    background-size:cover;
    background-position:center;
}

/* HEADER */

header{

    width:100%;

    background:white;

    color:#1e3a8a;

    padding:15px 40px;

    display:flex;

    justify-content:space-between;

    align-items:center;
}

.logo{

    display:flex;

    align-items:center;

    gap:10px;
}

.logo img{

    width:100px;

    height:100px;

    
}

.logo h1{

    font-size:24px;
}

nav a{

    text-decoration:none;

    color:white;

    background:#2563eb;

    padding:10px 15px;

    border-radius:5px;

    transition:0.3s;
}

nav a:hover{

    background:#1d4ed8;
}

/* CONTENU */

.main-content{

    flex:1;

    display:flex;

    justify-content:center;

    align-items:center;

    padding:30px;
}

.form-container{

    width:420px;

    background:white;

    padding:40px;

    border-radius:15px;

    box-shadow:0 10px 30px rgba(0,0,0,0.3);
}

.form-container h2{

    text-align:center;

    margin-bottom:25px;

    color:#1e3a8a;

    font-size:32px;
}

.input-box{

    margin-bottom:20px;
}

.input-box label{

    font-weight:bold;
}

.input-box input,
.input-box select{

    width:100%;

    padding:14px;

    border:1px solid #ccc;

    border-radius:8px;

    margin-top:5px;

    outline:none;

    font-size:15px;

    transition:0.3s;
}

.input-box input:focus,
.input-box select:focus{

    border-color:#2563eb;

    box-shadow:0 0 6px rgba(37,99,235,0.4);
}

#identifiant{

    background:#f1f5f9;

    color:#2563eb;

    font-weight:bold;
}

.btn{

    width:100%;

    padding:15px;

    border:none;

    background:#2563eb;

    color:white;

    font-size:17px;

    border-radius:8px;

    cursor:pointer;

    transition:0.3s;
}

.btn:hover{

    background:#1d4ed8;
}

.message{

    text-align:center;

    margin-bottom:20px;

    padding:12px;

    border-radius:6px;

    background:#f3f4f6;

    color:red;
}

.link{

    text-align:center;

    margin-top:20px;
}

.link a{

    color:#2563eb;

    text-decoration:none;

    font-weight:bold;
}

.link a:hover{

    text-decoration:underline;
}

/* FOOTER */

footer{

    background:#1e293b;

    color:white;

    text-align:center;

    padding:15px;
}

@media(max-width:500px){

    .form-container{

        width:100%;

        padding:25px;
    }

    .form-container h2{

        font-size:26px;
    }
}

</style>

</head>

<body>

<header>

    <div class="logo">

        <img src="logo.png" alt="Logo">

        <h1>Faso Zaaka</h1>

    </div>

    <nav>

        <a href="index.php">

            Retour à l'accueil

        </a>

    </nav>

</header>

<div class="main-content">

<div class="form-container">

    <h2>Inscription</h2>

    <?php if(!empty($message)): ?>

        <div class="message">

            <?= $message ?>

        </div>

    <?php endif; ?>

    <form method="POST">

        <div class="input-box">

            <label>Entrez votre nom</label>

            <input
                type="text"
                name="nom"
                required
            >

        </div>

        <div class="input-box">

            <label>Entrez votre prénom</label>

            <input
                type="text"
                name="prenom"
                required
            >

        </div>

        <div class="input-box">

            <label>Choisissez votre type de compte</label>

            <select
                name="role"
                id="role"
                onchange="genererIdentifiant()"
                required
            >

                <option value="">

                    

                </option>

                <option value="client">

                    Client

                </option>

                <option value="bailleur">

                    Bailleur

                </option>

            </select>

        </div>

        <div class="input-box">

            <label>Votre identifiant</label>

            <input
                type="text"
                id="identifiant"
                name="identifiant"
                readonly
            >

        </div>

        <div class="input-box">

            <label>Entrez votre email</label>

            <input
                type="email"
                name="email"
                required
            >

        </div>

        <div class="input-box">

            <label>Numéro de téléphone</label>

            <input
                type="text"
                name="telephone"
                required
            >

        </div>

        <div class="input-box">

            <label>Entrez un mot de passe</label>

            <input
                type="password"
                name="mot_de_passe"
                required
            >

        </div>

        <button
            type="submit"
            name="inscription"
            class="btn"
        >

            S'inscrire

        </button>

    </form>

    <div class="link">

        <a href="connection.php">

            Déjà un compte ? Connexion

        </a>

    </div>

</div>

</div>

<footer>

    © 2026 Faso Zaaka - Tous droits réservés

</footer>

<script>

function genererIdentifiant(){

    let role =
        document.getElementById("role").value;

    let nombre =
        Math.floor(
            1000 + Math.random() * 9000
        );

    let identifiant = "";

    if(role === "client"){

        identifiant = "CLI" + nombre;

    }

    else if(role === "bailleur"){

        identifiant = "BAI" + nombre;
    }

    document.getElementById(
        "identifiant"
    ).value = identifiant;
}

</script>

</body>

</html>