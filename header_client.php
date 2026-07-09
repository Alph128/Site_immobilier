<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Faso Zaaka</title>

    <style>


/* ======================
   RESET GLOBAL
====================== */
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

/* ======================
   BODY
====================== */
body{
    background:var(--bg);
    padding-top:var(--nav-height);
}

/* ======================
   NAVBAR
====================== */
nav{
    width:100%;
    height:120px;
    background:rgb(255, 255, 255);
    backdrop-filter: blur(10px);
    display:flex;
    justify-content:space-between;
    align-items:center;
    padding:0 8%;
    position:fixed;
    top:0;
    z-index:1000;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

.logo-container{
    display:flex;
    align-items:center;
    gap:25px;
    text-decoration:none;
}

.logo-img{
    width:80px;
    height:90px;
    object-fit:contain;
}

.logo-text{
    font-size:32px;
    font-weight:bold;
    color:var(--dark);
}

nav ul{
    display:flex;
    list-style:none;
    gap:25px;
}

nav ul li a{
    text-decoration:none;
    color:var(--text);
    font-weight:bold;
    transition:0.3s;
}

nav ul li a:hover{
    color:var(--primary);
}

/* ======================
   HERO
====================== */

.hero{
    height:55vh;
    position:relative;
    overflow:hidden;
    display:flex;
    justify-content:center;
    align-items:center;
    text-align:center;
    color:white;
    border-radius:30px;
}

/* SLIDES */
.slides{
    position:absolute;
    width:100%;
    height:100%;
    top:0;
    left:0;
}

.hero *{
    pointer-events:auto;
}
.hero:hover .slide{
    animation-play-state: paused;
}

/* chaque image */
.slide{
    position:absolute;
    width:100%;
    height:100%;
    background-size:cover;
    background-position:center;
    opacity:0;
    transition:1.2s ease-in-out;
    transform:scale(1.05);
}

/* active */
.slide.active{
    opacity:1;
    transform:scale(1);
}

/* overlay */
.hero-overlay{
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.55);
    z-index:1;
}

/* texte */
.hero-content{
    position:relative;
    z-index:2;
    padding:25px 40px;
    background:rgba(255,255,255,0.08);
    backdrop-filter: blur(10px);
    border-radius:12px;
}

.hero-content h1{
    font-size:65px;
}

.hero-content p{
    font-size:22px;
    margin-top:10px;
}

/* ======================
   SECTIONS
====================== */
.section{
    padding:80px 8%;
}

.section h2{
    text-align:center;
    margin-bottom:40px;
    font-size:38px;
    color:var(--text);
}

/* ======================
   GRID PROPRIÉTÉS
====================== */
.grid{
    width:90%;
    margin:40px auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
    gap:25px;
}

/* ======================
   CARD
====================== */
.card{
    background:white;
    border-radius:12px;
    overflow:hidden;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
    transition:0.3s;
}

.card:hover{
    transform:translateY(-6px);
}

.card img{
    width:100%;
    height:220px;
    object-fit:cover;
    object-position:center;
    display:block;
}

.content{
    padding:15px;
}

.content h3{
    margin-bottom:8px;
    color:var(--text);
}

.content p{
    color:#555;
}

/* PRICE */
.price{
    color:var(--primary);
    font-size:18px;
    font-weight:bold;
    margin-top:10px;
}

/* BUTTON */
.btn{
    display:inline-block;
    margin-top:12px;
    padding:10px 15px;
    background:var(--primary);
    color:white;
    text-decoration:none;
    border-radius:6px;
    transition:0.3s;
}

:root{
--primary:#2563eb;
--dark:#1e3a8a;
--text:#222;
--bg:#f5f5f5;
--nav-height:120px;
}

/* DECONNEXION */

.logout{
background:#dc2626;
color:white !important;
padding:10px 14px;
border-radius:10px;
transition:0.3s;
}

.logout:hover{
background:#b91c1c;
color:white !important;
transform:translateY(-3px);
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
padding:30px;
border-radius:12px;
width:320px;
text-align:center;
animation:pop 0.25s ease;
}

@keyframes pop{
from{
transform:scale(0.8);
opacity:0;
}
to{
transform:scale(1);
opacity:1;
}
}

.actions{
margin-top:20px;
display:flex;
justify-content:center;
gap:15px;
}

.btn-danger{
background:#dc2626;
color:white;
text-decoration:none;
padding:12px 20px;
border-radius:8px;
font-weight:bold;
transition:0.3s;
}

.btn-danger:hover{
transform:translateY(-4px);
box-shadow:0 8px 20px rgba(220,38,38,0.4);
}

.btn-cancel{
background:#e5e7eb;
border:none;
padding:12px 20px;
border-radius:8px;
cursor:pointer;
font-weight:bold;
transition:0.3s;
}

.btn-cancel:hover{
transform:translateY(-4px);
box-shadow:0 8px 20px rgba(0,0,0,0.15);
}


.btn:hover{
    background:var(--dark);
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
/* ======================
   FILTRE BAR
====================== */
.filter-bar{
    width:100%;
    background:white;
    padding:15px 8%;
    position:fixed;
    top:var(--nav-height);
    left:0;
    z-index:999;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
    display:flex;
    justify-content:center;
}

.filter-bar select{
    width:300px;
    padding:12px 18px;
    border:2px solid var(--primary);
    border-radius:30px;
    cursor:pointer;
    outline:none;
}

/* ======================
   HOVER IMAGE PRO
====================== */
.card img{
    transition:0.3s;
}

.card:hover img{
    transform:scale(1.03);
}

/* ======================
   RESPONSIVE
====================== */
@media(max-width:768px){

    .hero-content h1{
        font-size:40px;
    }

    nav ul{
        gap:15px;
    }

    .grid{
        grid-template-columns:1fr;
    }

    .filter-bar select{
        width:100%;
    }
}

    </style>

</head>

<body>

<!-- ===== NAVBAR ===== -->

<nav>

    <a href="accueil_client.php" class="logo-container">
        <img src="logo.png" class="logo-img">
        <span class="logo-text">Faso Zaaka</span>
    </a>

    <ul>

        <li>
            <a href="accueil_client.php">
                Accueil
            </a>
        </li>

        <li>
            <a href="mes_demandes.php">
                Mes rendez-vous
            </a>
        </li>

        <li>
            <a href="mes_favoris.php">
                Favoris
            </a>
        </li>

        <li>
            <a href="mon_compte.php">
                Mon compte
            </a>
        </li>

        <li>
            <a href="#" class="logout" onclick="openModal()">
                Déconnexion
            </a>
        </li>

    </ul>

</nav>

<!-- MODAL -->
<div id="logoutModal" class="modal">

    <div class="modal-box">

        <h2>Déconnexion</h2>

        <p>
            Voulez-vous vraiment vous déconnecter ?
        </p>

        <div class="actions">

            <a href="deconnection.php" class="btn-danger">
                Oui
            </a>

            <button onclick="closeModal()" class="btn-cancel">
                Annuler
            </button>

        </div>

    </div>

</div>
 <!-- ===== HERO ===== -->

    <section class="hero">

    <div class="slide active" style="background-image:url('uploads/1.JPG')"></div>

<div class="slide" style="background-image:url('uploads/2.JPG')"></div>

<div class="slide" style="background-image:url('uploads/3.JPG')"></div>

    <div class="hero-overlay"></div>

    <div class="hero-content">

        <h1>FASO ZAAKA</h1>
        <p>Trouvez votre maison, villa ou terrain idéal</p>

    </div>

</section>

<script>

let index = 0;
const slides = document.querySelectorAll(".slide");

function showSlide(){

    slides.forEach(slide => slide.classList.remove("active"));

    index = (index + 1) % slides.length;

    slides[index].classList.add("active");
}

// démarre proprement
setInterval(showSlide, 3500);

function openModal(){
    document.getElementById("logoutModal").style.display = "flex";
}

function closeModal(){
    document.getElementById("logoutModal").style.display = "none";
}
window.onclick = function(e){

```
const modal = document.getElementById("logoutModal");

if(e.target === modal){
    closeModal();
}
```

}

</script>