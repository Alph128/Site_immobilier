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
    <title>Mes propriétés</title>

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
    background:#F9FAFB;;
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
            background: #ffffff;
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


/* Hover général */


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


        .actions{
            display:flex;
            justify-content:center;
            gap:10px;
            flex-wrap:wrap;
        }
        .btn{
    background:#eff6ff;
    color:#2563eb;
    border:1px solid #bfdbfe;
    padding:12px 18px;
    border-radius:10px;
    font-size:13px;
    font-weight:bold;
    text-align:center;
    transition:0.3s;
    text-decoration:none;
}

.btn:hover{
    padding:12px 18px;
    border:none;
    background:#eff6ff;
    color:#2563eb;
    border-color:#bfdbfe;
    transform:translateY(+2px);
}


.actions{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
    flex-wrap:wrap;
}

.annonce-traitee{
    background:whitesmoke;
    color:#9ca3af;
    padding:12px 18px;
    border-radius:10px;
    font-size:13px;
    font-weight:bold;
    text-align:center;
    transition:0.3s;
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

    <h1>Mes propriétés</h1>

    <a href="ajouter_propriete.php" class="btn-ajouter">
        Ajouter une propriété
    </a>

    <?php if(count($proprietes) > 0): ?>

        <table>

            <tr>
                <th>Image</th>
                <th>Titre</th>
                <th>Option</th>

                <th>Prix</th>
                <th>Statut</th>
                <th>Actions</th>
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
                        <?php echo htmlspecialchars($propriete['option_propriete']); ?>
                    </td>

                    <td>
                        <?php echo number_format($propriete['prix'],0,' ',' '); ?> FCFA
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

                    <td>

                        <div class="actions">

    <a href="details_propriete.php?id=<?php echo $propriete['id']; ?>" 
       class="btn details">
        Details
    </a>

    <?php if($propriete['statut'] == 'en_attente'): ?>

        <a href="modifier_propriete.php?id=<?php echo $propriete['id']; ?>" 
           class="btn modifier">
            Modifier
        </a>

        <a href="supprimer_propriete.php?id=<?php echo $propriete['id']; ?>" 
           class="btn supprimer"
           onclick="return confirm('Voulez-vous vraiment supprimer cette propriété ?')">
            Supprimer
        </a>

    <?php else: ?>

       <div class="annonce-traitee">
    Annonce déjà traitée
</div>

    <?php endif; ?>

</div>

                    </td>

                </tr>

            <?php endforeach; ?>

        </table>

    <?php else: ?>

        <div class="aucune">
            <h3>Aucune propriété trouvée</h3>
        </div>

    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>

</body>
</html>