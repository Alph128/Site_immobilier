<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}

if(!isset($_SESSION["utilisateur"]) || $_SESSION["utilisateur"]["role"] != "manager"){
    header("Location: connection.php");
    exit();
}

$user = $_SESSION["utilisateur"];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Manager Dashboard</title>

    <style>
        body{
    margin:0;
    font-family:Arial, Helvetica, sans-serif;
    background:#f4f6f9;
}
body{
    margin:0;
    padding-top:90px; /* EXACTEMENT comme header */
}
.header{
    background:white;
    height:100px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 2px 15px rgba(0,0,0,0.08);
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:90px;
    z-index:9999;
}

.logo-container{
    display:flex;
    align-items:center;
    gap:15px;
}

.logo-img{
    width:60px;
    height:60px;
    object-fit:contain;
}

.logo-text{
    font-size:28px;
    font-weight:bold;
    color:#1e3a8a;
}

.manager-badge{
    background:#2563eb;
    color:white;
    padding:4px 10px;
    border-radius:20px;
    font-size:12px;
    display:inline-block;
    margin-top:5px;
}
.nav{
    display:flex;
    gap:15px;
    position:fixed;
}
.header nav{
    display:flex;
    gap:8px;
    flex-wrap:wrap;
}

.header nav a{
    text-decoration:none;
    color:#334155;
    font-weight:bold;
    padding:10px 14px;
    border-radius:10px;
    transition:0.3s;
}

.header nav a:hover{
    background:#eff6ff;
    color:#2563eb;
    transform:translateY(-2px);
}


/* DROPDOWN */
.dropdown{
    position:relative;
}

.dropbtn{
    cursor:pointer;
    display:flex;
    align-items:center;
    gap:5px;
}

/* MENU DROPDOWN */
.dropdown-content{
    display:none;
    position:absolute;
    top:110%;
    left:0;
    background:white;
    min-width:180px;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);
    border-radius:8px;
    overflow:hidden;
}

.dropdown-content a{
    display:block;
    padding:10px 12px;
    font-size:14px;
}

/* OPEN */
.dropdown.open .dropdown-content{
    display:block;
}

/* DECONNEXION ROUGE */
.logout{
    background:#dc2626;
    color:white !;
}

.logout:hover{
    background:red;
    color:white ;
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
    z-index:10000;
}

.modal-box{
    background:white;
    padding:25px;
    border-radius:10px;
    text-align:center;
    width:300px;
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

.logout{
    color:blue;
    background:#dc2626; 
    padding:10px 14px;
    border-radius:10px;
    transition:0.3s;
}

.logout:hover{
    background:#b91c1c;
    transform:translateY(-2px);
}
  </style>
</head>
<body>

<div class="header">

    <div class="logo-container">

        <img src="logo.png" class="logo-img">

        <div>

            <div class="logo-text">
                Faso Zaaka
            </div>

            <div class="manager-badge">
                Espace Manager
            </div>

        </div>

    </div>

    <nav>

    <a href="accueil_manager.php">Propriétés</a>

    <div class="dropdown">
        <a href="#" class="dropbtn" onclick="toggleDropdown(event)">
            Demandes <span class="arrow">▼</span>
        </a>

        <div class="dropdown-content">
            <a href="demandes.php">En cours</a>
            <a href="traites.php">Traitées</a>
        </div>
    </div>

    <a href="assignation.php">Assignations</a>

    <div class="dropdown">
        <a href="#" class="dropbtn" onclick="toggleDropdown(event)">
            Gestion des comptes <span class="arrow">▼</span>
        </a>

        <div class="dropdown-content">
            <a href="utilisateurs.php">Utilisateurs</a>
            <a href="agents.php">Agents</a>
        </div>
    </div>

    <a href="statistiques.php">Statistiques</a>

    <div class="dropdown">
    <a href="#" class="dropbtn" onclick="toggleDropdown(event)">
        Export <span>▼</span>
    </a>

    <div class="dropdown-content">
        <a href="export_xml.php">Export XML</a>
        <a href="XML/export_pdf.php">Export PDF</a>
    </div>
</div>

    <a href="#" class="logout" onclick="openModal()">Deconnexion</a>

</nav>

</div>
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

<style>
    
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
    padding:30px;
    border-radius:12px;
    width:320px;
    text-align:center;
    animation:pop 0.25s ease;
}

@keyframes pop{
    from{transform:scale(0.8); opacity:0;}
    to{transform:scale(1); opacity:1;}
}

.actions{
    margin-top:20px;
    display:flex;
    justify-content:center;
    gap:15px;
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

<script>
function openModal(){
    document.getElementById("logoutModal").style.display = "flex";
}

function closeModal(){
    document.getElementById("logoutModal").style.display = "none";
}
function toggleDropdown(e){
    e.preventDefault();
    e.stopPropagation();

    const dropdown = e.currentTarget.parentElement;

    document.querySelectorAll(".dropdown").forEach(d => {
        if(d !== dropdown){
            d.classList.remove("open");
        }
    });

    dropdown.classList.toggle("open");
}

document.addEventListener("click", function(){
    document.querySelectorAll(".dropdown").forEach(d => {
        d.classList.remove("open");
    });
});
</script>