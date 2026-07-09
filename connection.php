<?php
session_start();
require_once 'database.php';

$message = "";

if(isset($_POST['connexion'])){

    $identifiant = htmlspecialchars($_POST['identifiant']);
    $mot_de_passe = $_POST['mot_de_passe'];

    $requete = $pdo->prepare("
        SELECT * FROM utilisateurs
        WHERE identifiant = ?
    ");

    $requete->execute([$identifiant]);
    $utilisateur = $requete->fetch();

    if($utilisateur){

        if(password_verify($mot_de_passe, $utilisateur['mot_de_passe'])){

            $_SESSION['utilisateur'] = $utilisateur;

            if($utilisateur['role'] == 'client'){
                header("Location: accueil_client.php");
                exit();
            }elseif($utilisateur['role'] == 'bailleur'){
                header("Location: mes_propriete.php");
                exit();
            }elseif($utilisateur['role'] == 'agent'){
                header("Location: accueil_agent.php");
                exit();
            }elseif($utilisateur['role'] == 'manager'){
                header("Location: accueil_manager.php");
                exit();
            }else{
                header("Location: index.php");
                exit();
            }

        }else{
            $message = "Mot de passe incorrect.";
        }

    }else{
        $message = "Identifiant introuvable.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Connexion - Faso Zaaka</title>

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
    background: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)),
    url('creation-site-immobilier-saphir.jpg');
    background-size:cover;
    background-position:center;
}

/* HEADER */
header{
    width:100%;
    background:white;
    color:white;
    padding:05px 40px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    position:fixed;
    top:0;
    z-index:1000;
}

.logo{
    display:flex;
    align-items:center;
    gap:12px;
}

.logo img{
    width:100px;
    height:100px;
    
}

.logo h1{
    font-size:22px;
    color:#1e3a8a;
}

/* LINK */
nav a{
    text-decoration:none;
    color:white;
    background:#2563eb;
    padding:10px 15px;
    border-radius:6px;
    transition:0.3s;
}

nav a:hover{
    background:#1d4ed8;
}

/* CENTER */
.main-content{
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
    padding-top:80px;
}

/* FORM */
.form-container{
    width:380px;
    background:white;
    padding:35px;
    border-radius:12px;
    box-shadow:0 10px 30px rgba(0,0,0,0.25);
    backdrop-filter: blur(10px);
}

.form-container h2{
    text-align:center;
    margin-bottom:20px;
    color:#1e3a8a;
}

.input-box{
    margin-bottom:18px;
}

.input-box label{
    font-weight:bold;
    font-size:14px;
}

.input-box input{
    width:100%;
    padding:12px;
    border:1px solid #ddd;
    border-radius:8px;
    margin-top:5px;
    outline:none;
    transition:0.3s;
}

.input-box input:focus{
    border-color:#2563eb;
    box-shadow:0 0 5px rgba(37,99,235,0.3);
}

/* BUTTON */
.btn{
    width:100%;
    padding:12px;
    border:none;
    background:#2563eb;
    color:white;
    font-size:15px;
    border-radius:8px;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    background:#1d4ed8;
}

/* MESSAGE */
.message{
    text-align:center;
    margin-bottom:15px;
    color:#dc2626;
    font-weight:bold;
}

/* LINK */
.link{
    text-align:center;
    margin-top:15px;
}

.link a{
    color:#2563eb;
    text-decoration:none;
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

</style>
</head>

<body>

<header>
    <div class="logo">
        <img src="logo.png" alt="Logo">
        <h1>Faso Zaaka</h1>
    </div>

    <nav>
        <a href="index.php">Retour à l'accueil</a>
    </nav>
</header>

<div class="main-content">

    <div class="form-container">

        <h2>Connexion</h2>

        <?php if(!empty($message)): ?>
            <p class="message"><?= $message ?></p>
        <?php endif; ?>

        <form method="POST">

            <div class="input-box">
                <label>Identifiant</label>
                <input type="text" name="identifiant" required>
            </div>

            <div class="input-box">
                <label>Mot de passe</label>
                <input type="password" name="mot_de_passe" required>
            </div>

            <button type="submit" name="connexion" class="btn">
                Se connecter
            </button>

        </form>

        <div class="link">
            <a href="inscription.php">Créer un compte</a>
        </div>

    </div>

</div>

<footer>
    © 2026 Faso Zaaka - Tous droits réservés
</footer>

</body>
</html>