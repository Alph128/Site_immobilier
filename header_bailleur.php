<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Faso Zaaka - Bailleur</title>

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

:root{
    --primary:#2563eb;
    --dark:#1e3a8a;
    --text:#222;
    --bg:#f5f5f5;
    --nav-height:90px;
}

/* BODY */
body{
    background:var(--bg);
    padding-top:var(--nav-height);
}

/* NAV */
nav{
    width:100%;
    height:90px;
    background:white;
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 8%;
    position:fixed;
    top:0;
    z-index:1000;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

/* LOGO */
.logo-container{
    display:flex;
    align-items:center;
    gap:15px;
    text-decoration:none;
}

.logo-img{
    width:60px;
    height:60px;
    object-fit:contain;
}

.logo-text{
    font-size:26px;
    font-weight:bold;
    color:var(--dark);
}

/* MENU */
nav ul{
    display:flex;
    list-style:none;
    gap:18px;
    align-items:center;
}

nav ul li a{
    text-decoration:none;
    color:var(--text);
    font-weight:bold;
    padding:8px 12px;
    border-radius:6px;
    transition:0.3s;
}

nav ul li a:hover{
    background:#eef2ff;
    color:var(--primary);
}

/* LOGOUT (STYLE BOUTON ROUGE) */
.logout{
    background:#dc2626;
    color:white !important;
    padding:8px 12px;
    border-radius:6px;
    text-decoration:none;
    transition:0.3s;
}

.logout:hover{
    background:#b91c1c;
}

/* MODAL */
.modal{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.6);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:9999;
}

.modal-box{
    background:white;
    padding:25px;
    border-radius:10px;
    width:320px;
    text-align:center;
}

.actions{
    margin-top:20px;
    display:flex;
    justify-content:center;
    gap:10px;
}

.btn-danger{
    background:#dc2626;
    color:white;
    padding:10px 15px;
    border-radius:6px;
    text-decoration:none;
}

.btn-cancel{
    background:#e5e7eb;
    border:none;
    padding:10px 15px;
    border-radius:6px;
    cursor:pointer;
}

.btn-cancel:hover{
    background:#d1d5db;
}

/* RESPONSIVE */
@media(max-width:768px){
    nav{
        padding:0 5%;
    }

    nav ul{
        gap:10px;
        font-size:14px;
    }

    .logo-text{
        font-size:20px;
    }
}
.btn-danger,
.btn-cancel{
    min-width:140px;
    padding:12px 20px;
    text-align:center;
    font-weight:bold;
}

.btn-danger{
    background:#dc2626;
    color:white;
    padding:10px 15px;
    border-radius:6px;
    text-decoration:none;
    transition:0.25s;
    display:inline-block;
}

.btn-danger:hover{
    transform:translateY(-4px);
    box-shadow:0 8px 20px rgba(220,38,38,0.4);
}

.btn-cancel{
    background:#e5e7eb;
    border:none;
    padding:10px 15px;
    border-radius:6px;
    cursor:pointer;
    transition:0.25s;
}

.btn-cancel:hover{
    transform:translateY(-4px);
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
}
</style>
</head>

<body>

<nav>

    <a href="accueil_bailleur.php" class="logo-container">
        <img src="logo.png" class="logo-img">
        <span class="logo-text">Faso Zaaka</span>
    </a>

    <ul>
       <li><a href="mes_propriete.php">Mes propriétés</a></li>
       <li><a href="historique_annonces.php">Historique</a></li>
        <li><a href="ajouter_propriete.php">Ajouter</a></li>
        <li><a href="mon_compte_bailleur.php">Compte</a></li>

        <li>
            <a href="#" class="logout" onclick="openModal()">Déconnexion</a>
        </li>
    </ul>

</nav>

<!-- MODAL -->
<div id="logoutModal" class="modal">

    <div class="modal-box">

        <h2>Déconnexion</h2>
        <p>Voulez-vous vraiment vous déconnecter ?</p>

        <div class="actions">

            <a href="deconnection.php" class="btn-danger">Oui</a>
            <button onclick="closeModal()" class="btn-cancel">
                Annuler
            </button>

        </div>

    </div>

</div>

<script>
function openModal(){
    document.getElementById("logoutModal").style.display = "flex";
}
function closeModal(){
    document.getElementById("logoutModal").style.display = "none";
}
</script>

</body>
</html>