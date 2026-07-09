<?php

session_start();
require_once 'database.php';

if (!isset($_SESSION["utilisateur"])) {

    header("Location: accueil_bailleur.php");
    exit();
}

$id_bailleur = $_SESSION["utilisateur"]["id"];

$sql = "SELECT * FROM proprietes 
        WHERE bailleur_id = ?
        ORDER BY id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id_bailleur]);

$proprietes = $stmt->fetchAll();
include 'header_bailleur.php';

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon historique</title>

    <style>

        body{
            margin:0;
            padding:0;
            font-family: Arial, sans-serif;
            background:#f4f6f9;
        }
body{
    margin:0;
    padding-top:100px;
    background:#f4f6f9;
    font-family:Arial, sans-serif;
}
        .container{
            width:90%;
            margin:30px auto;
        }

        h1{
            color:#1e3a5f;
            margin-bottom:20px;
        }

        .btn-ajouter{
            display:inline-block;
            padding:12px 18px;
            background:#1e3a5f;
            color:white;
            text-decoration:none;
            border-radius:5px;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            background:white;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        table th{
            background:#1e3a5f;
            color:white;
            padding:15px;
            text-align:center;
        }

        table td{
            padding:15px;
            border-bottom:1px solid #ddd;
            text-align:center;
        }

        img{
            width:100px;
            height:70px;
            object-fit:cover;
            border-radius:5px;
        }

        .badge{
            padding:7px 12px;
            border-radius:20px;
            color:white;
            font-size:14px;
        }

        .en-attente{
            background:orange;
        }

        .publiee{
            background:green;
        }

        .retiree{
            background:red;
        }
        .refusee{
            background:red;
        }

        .btn{
            padding:8px 14px;
            border:none;
            border-radius:5px;
            text-decoration:none;
            color:white;
            font-size:14px;
        }

        .modifier{
            background:#007bff;
        }

        .supprimer{
            background:#dc3545;
        }

        .details{
            background:#28a745;
        }

        .actions{
            display:flex;
            justify-content:center;
            gap:10px;
            flex-wrap:wrap;
        }

        .aucune{
            background:white;
            padding:20px;
            text-align:center;
            box-shadow:0 2px 10px rgba(0,0,0,0.1);
        }

        @media(max-width:768px){

            table{
                font-size:13px;
            }

            img{
                width:70px;
                height:50px;
            }

            .btn{
                padding:6px 10px;
                font-size:12px;
            }
        }

    </style>
</head>
<body>



<div class="container">

    <h1>Mon historique</h1>


    <?php if(count($proprietes) > 0): ?>

        <table>

            <tr>
                <th>Image</th>
                <th>Titre</th>
                
                <th>Statut</th>
                
            </tr>

            <?php foreach($proprietes as $propriete): ?>

                <tr>

                    <td>
                        <img src="uploads/<?php echo htmlspecialchars($propriete['photo']); ?>" alt="">
                    </td>

                    <td>
                        <?php echo htmlspecialchars($propriete['titre']); ?>
                    </td>
                    


                    <td>

                        <?php
                            $statut = $propriete['statut'];

                            if($statut == 'en_attente'){
                                echo "<span class='badge en-attente'>En attente</span>";
                            }
                            elseif($statut == 'publiee'){
                                echo "<span class='badge publiee'>Publiée</span>";
                            }
                            elseif($statut == 'refusee'){
                                echo "<span class='badge refusee'>Refusée</span>";
                            }
                            else{
                                echo "<span class='badge refusee'>Refusée</span>";
                            }
                        ?>

                    </td>

                    

                </tr>

            <?php endforeach; ?>

        </table>

    <?php else: ?>

        
    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>

</body>
</html>