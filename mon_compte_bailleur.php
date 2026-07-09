<?php
session_start();

include "database.php";

/*
|--------------------------------------------------------------------------
| SECURITE
|--------------------------------------------------------------------------
*/

if(
    !isset($_SESSION["utilisateur"])
){

    header("Location: accueil_bailleur.php");

    exit();
}

/*
|--------------------------------------------------------------------------
| RECUPERATION INFORMATIONS UTILISATEUR
|--------------------------------------------------------------------------
*/

$identifiant =
$_SESSION["utilisateur"]["identifiant"];

$sql = "SELECT * FROM utilisateurs
        WHERE identifiant = :identifiant";

$stmt = $pdo->prepare($sql);

$stmt->execute([

    "identifiant" => $identifiant

]);

$utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| HEADER
|--------------------------------------------------------------------------
*/

include "header_bailleur.php";

?>

<style>

.page-title{

    text-align:center;

    color:#2c3e50;

    margin:30px 0;

    font-size:40px;
}

/* ==========================================================================
   CARD
========================================================================== */

.card{

    max-width:750px;

    margin:auto;

    background:white;

    border-radius:12px;

    overflow:hidden;

    box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

/* ==========================================================================
   CARD HEADER
========================================================================== */

.card-header{

    background:#34495e;

    color:white;

    padding:30px;

    text-align:center;
}

.card-header h2{

    margin:0;

    font-size:32px;
}

.role{

    margin-top:15px;

    display:inline-block;

    background:#f1c40f;

    color:#2c3e50;

    padding:8px 18px;

    border-radius:20px;

    font-weight:bold;
}

/* ==========================================================================
   CARD CONTENT
========================================================================== */

.card-content{

    padding:35px;
}

/* ==========================================================================
   INFO BOX
========================================================================== */

.info-box{

    background:#f9f9f9;

    border-left:5px solid #2c3e50;

    padding:18px;

    margin-bottom:20px;

    border-radius:8px;
}

.info-box h3{

    margin-top:0;

    margin-bottom:10px;

    color:#2c3e50;
}

.info-box p{

    margin:0;

    color:#333;

    font-size:17px;
}

/* ==========================================================================
   IDENTIFIANT
========================================================================== */

.identifiant{

    background:#fffbea;

    border-left:5px solid #f1c40f;
}

.identifiant p{

    color:#d35400;

    font-size:20px;

    font-weight:bold;
}

/* ==========================================================================
   RESPONSIVE
========================================================================== */

@media(max-width:768px){

    .page-title{

        font-size:30px;
    }

    .card-header h2{

        font-size:25px;
    }

}

</style>

<div class="container">

    <h1 class="page-title">

        Mon Compte

    </h1>

    <div class="card">

        <!-- HEADER CARTE -->

        <div class="card-header">

            <h2>

                <?php echo $utilisateur["nom"]; ?>

                <?php echo $utilisateur["prenom"]; ?>

            </h2>

            <div class="role">

                <?php echo ucfirst($utilisateur["role"]); ?>

            </div>

        </div>

        <!-- CONTENU -->

        <div class="card-content">

            <!-- IDENTIFIANT -->

            <div class="info-box identifiant">

                <h3>

                    Identifiant

                </h3>

                <p>

                    <?php echo $utilisateur["identifiant"]; ?>

                </p>

            </div>

            <!-- EMAIL -->

            <div class="info-box">

                <h3>

                    Email

                </h3>

                <p>

                    <?php echo $utilisateur["email"]; ?>

                </p>

            </div>

            <!-- TELEPHONE -->

            <div class="info-box">

                <h3>

                    Téléphone

                </h3>

                <p>

                    <?php echo $utilisateur["telephone"]; ?>

                </p>

            </div>

            <!-- ROLE -->

            <div class="info-box">

                <h3>

                    Type de compte

                </h3>

                <p>

                    <?php echo ucfirst($utilisateur["role"]); ?>

                </p>

            </div>

        </div>

    </div>

</div>

<?php

/*
|--------------------------------------------------------------------------
| FOOTER
|--------------------------------------------------------------------------
*/

include "footer.php";

?>