<?php
include 'header_index.php';

require_once 'database.php';


$requete = $pdo->query("
    SELECT * FROM proprietes
    WHERE statut = 'publiee'
    ORDER BY date_publication DESC
    LIMIT 6
");

$proprietes = $requete->fetchAll();

$maisons = $pdo->query("
SELECT COUNT(*)
FROM proprietes
WHERE type='Maison'
AND statut='publiee'
")->fetchColumn();

$villas = $pdo->query("
SELECT COUNT(*)
FROM proprietes
WHERE type='Villa'
AND statut='publiee'
")->fetchColumn();

$appartements = $pdo->query("
SELECT COUNT(*)
FROM proprietes
WHERE type='Appartement'
AND statut='publiee'
")->fetchColumn();

$terrains = $pdo->query("
SELECT COUNT(*)
FROM proprietes
WHERE type='Terrain'
AND statut='publiee'
")->fetchColumn();

$locations = $pdo->query("
SELECT COUNT(*)
FROM proprietes
WHERE option_propriete='Location'
AND statut='publiee'
")->fetchColumn();

$ventes = $pdo->query("
SELECT COUNT(*)
FROM proprietes
WHERE option_propriete='Vente'
AND statut='publiee'
")->fetchColumn();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faso Zaaka</title>

    <style>
        /* SECTIONS */
.categories{
    padding:80px 8%;
}

    .categories h2{
        text-align:center;
        margin-bottom:30px;
        font-size:36px;
        color:#1e3a8a;
    }

    /* TYPES DE PROPRIÉTÉS */
    .categories-grid{
        display:flex;
        justify-content:center;
        gap:25px;
        flex-wrap:wrap;
    }

    .categorie-card{
        width:240px;
        background:white;
        border-radius:12px;
        overflow:hidden;
        text-decoration:none;
        color:black;
        box-shadow:0 5px 15px rgba(0,0,0,0.1);
        transition:0.3s;
    }

    .categorie-card:hover{
        transform:translateY(-10px);
        box-shadow:0 10px 25px rgba(0,0,0,0.15);
    }

    .categorie-card img{
        width:100%;
        height:180px;
        object-fit:cover;
    }

    .categorie-card h3{
        text-align:center;
        padding:15px;
        font-size:20px;
    }

    /* OPTIONS LOCATION / VENTE */
    .category-grid{
        display:flex;
        justify-content:center;
        gap:20px;
        flex-wrap:wrap;
    }

    .category-card{
        width:250px;
        background:white;
        padding:30px;
        border-radius:12px;
        text-decoration:none;
        color:black;
        text-align:center;
        box-shadow:0 5px 15px rgba(0,0,0,0.1);
        transition:0.3s;
    }

    .category-card:hover{
        transform:translateY(-5px);
        box-shadow:0 10px 25px rgba(0,0,0,0.15);
    }

    .category-card h3{
        color:#1e3a8a;
        margin-bottom:15px;
    }

    .category-card span{
        font-size:40px;
        font-weight:bold;
        color:#2563eb;
    }


        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:Arial, Helvetica, sans-serif;
        }

        body{
            background:#f5f5f5;
        }

        

        /* ===== HERO ===== */

        .hero{
            height:60vh;

            background:
            linear-gradient(rgba(0,0,0,0.5),
            rgba(0,0,0,0.5)),
            url('creation-site-immobilier-saphir.jpg');

            background-size:cover;
            background-position:center;

            display:flex;
            justify-content:center;
            align-items:center;
            text-align:center;
            color:white;
            padding:20px;
        }

        .hero-content h1{
            font-size:70px;
            margin-bottom:20px;
        }

        .hero-content p{
            font-size:25px;
            margin-bottom:30px;
        }

        .btn{
            display:inline-block;
            padding:15px 35px;
            background:#2563eb;
            color:white;
            text-decoration:none;
            border-radius:5px;
            transition:0.3s;
        }

        .login-link{
    color:blue;
    font-weight:bold;
    text-decoration:none;
}

.login-link:hover{
    text-decoration:underline;
}
        .btn:hover{
            background:blue;
        }

        /* ===== SECTION ===== */

        .section{
            padding:80px 8%;
        }

        .section h2{
            text-align:center;
            margin-bottom:40px;
            font-size:40px;
            color:#222;
        }

        /* ===== CARDS ===== */

        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(280px,1fr));
            gap:25px;
        }

        .card{
            background:white;
            border-radius:10px;
            overflow:hidden;
            box-shadow:0 5px 15px rgba(0,0,0,0.1);
            transition:0.3s;
        }

        .card:hover{
            transform:translateY(-10px);
        }

        .card img{
            width:100%;
            height:230px;
            object-fit:cover;
        }

        .card-content{
            padding:20px;
        }

        .card-content h3{
            margin-bottom:10px;
            color:#111;
        }

        .card-content p{
            color:#555;
        }

        .price{
            color:#2563eb;
            font-size:22px;
            font-weight:bold;
            margin-top:15px;
        }

        .message{
            color:red;
            margin-top:15px;
            font-weight:bold;
        }


        /* ===== RESPONSIVE ===== */

        @media(max-width:768px){

            nav{
                flex-direction:column;
                gap:15px;
            }

            .hero-content h1{
                font-size:45px;
            }

            .hero-content p{
                font-size:18px;
            }

            nav ul{
                gap:15px;
            }

        }

        .btn-voir-plus{
    display:inline-block;
    margin-top:15px;
    padding:10px 18px;
    background:#2563eb;
    color:white;
    text-decoration:none;
    border-radius:8px;
    font-weight:bold;
    transition:0.3s ease;
    box-shadow:0 4px 12px rgba(37,99,235,0.25);
}

.btn-voir-plus:hover{
    background:#1e40af;
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(37,99,235,0.35);
}
    </style>

</head>
<body>


   

    <!-- ===== PROPRIETES ===== -->

    <section class="categories">

    <h2>Explorer par type</h2>

    <div class="categories-grid">

        <a href="maison.php" class="categorie-card">
            <img src="uploads/maisonphp.webp" alt="Maison">
            <h3>Maisons</h3>
        </a>

        <a href="villa.php" class="categorie-card">
            <img src="uploads/villaphp.webp" alt="Villa">
            <h3>Villas</h3>
        </a>

        <a href="appartement.php" class="categorie-card">
            <img src="uploads/appart.webp" alt="Appartement">
            <h3>Appartements</h3>
        </a>

        <a href="terrain.php" class="categorie-card">
            <img src="uploads/terre.webp" alt="Terrain">
            <h3>Terrains</h3>
        </a>

    </div>
</section>
<section class="categories">

    <h2>Explorer par option</h2>

    <div class="category-grid">

        <a href="location.php" class="category-card">
            <h3>Location</h3>
            <span><?= $locations ?></span>
        </a>

        <a href="vente.php" class="category-card">
            <h3>Vente</h3>
            <span><?= $ventes ?></span>
        </a>

    </div>
</section>
 <section class="section">

        <h2>
            Dernières propriétés
        </h2>

        <div class="cards">

            <?php foreach($proprietes as $propriete): ?>

                <div class="card">

                    <img src="uploads/<?= htmlspecialchars($propriete['photo']) ?>" alt="">

                    <div class="card-content">


                        <h3>
                            <?= htmlspecialchars($propriete['titre']) ?>
                        </h3>


                            

                            <p>
                                <?= htmlspecialchars($propriete['zone_geographique']) ?>

                            </p>

                            <div class="price">

                                <?= number_format($propriete['prix'], 0, ',', ' ') ?>

                                FCFA

                            </div>

                            <a href="detail_propriete.php?id=<?= $propriete['id'] ?>" class="btn-voir-plus">
    Voir plus
</a>
                        

                            <!-- Visiteur -->

                        <p class="message">
                            <a href="connection.php" class="login-link">
                            Connectez-vous pour en voir plus
                            </a>
                        </p>

                        

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </section>

   <?php include 'footer.php'; ?>

</body>
</html>