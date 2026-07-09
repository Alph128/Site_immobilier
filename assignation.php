<?php
session_start();
require_once "database.php";

if(
    !isset($_SESSION["utilisateur"]) ||
    $_SESSION["utilisateur"]["role"] != "manager"
){
    header("Location: connection.php");
    exit();
}

/*
    🧑‍💼 AGENTS
*/
$agents = $pdo->query("
    SELECT * FROM utilisateurs
    WHERE role = 'agent'
")->fetchAll(PDO::FETCH_ASSOC);

/*
    🔵 CLIENTS NON ASSIGNÉS
*/
$clients = $pdo->query("
    SELECT *
    FROM utilisateurs u
    WHERE u.role = 'client'
    AND u.id NOT IN (
        SELECT a.client_id
        FROM assignations a
        WHERE a.client_id IS NOT NULL
    )
")->fetchAll(PDO::FETCH_ASSOC);

/*
    🟢 BAILLEURS NON ASSIGNÉS
*/
$bailleurs = $pdo->query("
    SELECT *
    FROM utilisateurs u
    WHERE u.role = 'bailleur'
    AND u.id NOT IN (
        SELECT a.bailleur_id
        FROM assignations a
        WHERE a.bailleur_id IS NOT NULL
    )
")->fetchAll(PDO::FETCH_ASSOC);

/*
    🔥 TRAITEMENT ASSIGNATION
*/
if($_SERVER["REQUEST_METHOD"] == "POST"){

    $agent_id = $_POST["agent_id"];

    /* =========================
       🔵 CLIENT → AGENT
    ========================== */
    if(isset($_POST["client_id"])){

        $client_id = $_POST["client_id"];

        $check = $pdo->prepare("
            SELECT id FROM assignations
            WHERE client_id = ?
        ");
        $check->execute([$client_id]);

        if($check->rowCount() > 0){

            $update = $pdo->prepare("
                UPDATE assignations
                SET agent_id = ?, date_affectation = NOW()
                WHERE client_id = ?
            ");
            $update->execute([$agent_id, $client_id]);

        }else{

            $insert = $pdo->prepare("
                INSERT INTO assignations(agent_id, client_id, date_affectation)
                VALUES(?, ?, NOW())
            ");
            $insert->execute([$agent_id, $client_id]);
        }
    }

    /* =========================
       🟢 BAILLEUR → AGENT
    ========================== */
    if(isset($_POST["bailleur_id"])){

        $bailleur_id = $_POST["bailleur_id"];

        $check = $pdo->prepare("
            SELECT id FROM assignations
            WHERE bailleur_id = ?
        ");
        $check->execute([$bailleur_id]);

        if($check->rowCount() > 0){

            $update = $pdo->prepare("
                UPDATE assignations
                SET agent_id = ?, date_affectation = NOW()
                WHERE bailleur_id = ?
            ");
            $update->execute([$agent_id, $bailleur_id]);

        }else{

            $insert = $pdo->prepare("
                INSERT INTO assignations(agent_id, bailleur_id, date_affectation)
                VALUES(?, ?, NOW())
            ");
            $insert->execute([$agent_id, $bailleur_id]);
        }
    }

    header("Location: assignation.php?success=1");
    exit();
}

include "header_manager.php";
?>

<style>

body{
    background:#f4f6f9;
    font-family:Arial, sans-serif;
}

/* Message lorsqu'il n'y a aucun élément */
.aucun-message{
    flex: 1;
    background: #fee2e2;
    color: #b91c1c;
    padding: 12px;
    border-radius: 8px;
    font-weight: bold;
    border: 1px solid #fecaca;
}

.container{
    width:90%;
    margin:30px auto;
}

h2{
    color:#1e3a8a;
    margin-bottom:15px;
}

.grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(350px,1fr));
    gap:20px;
}

.card{
    background:white;
    padding:20px;
    border-radius:12px;
    box-shadow:0 5px 15px rgba(0,0,0,0.08);
}

/* Ligne badge + select */
.ligne-select{
    display:flex;
    align-items:center;
    gap:12px;
    margin:10px 0;
}

/* Badge bleu */
.badge{
    background:#2563eb;
    color:white;
    padding:10px 18px;
    border-radius:50px;
    font-size:14px;
    font-weight:bold;
    white-space:nowrap;
}

/* Select */
.ligne-select select{
    flex:1;
    padding:12px;
    border:1px solid #ccc;
    border-radius:8px;
    font-size:15px;
    outline:none;
    transition:0.3s;
}

.ligne-select select:focus{
    border-color:#2563eb;
    box-shadow:0 0 5px rgba(37,99,235,0.3);
}

/* Bouton */
button{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#2563eb;
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
    margin-top:15px;
}

button:hover{
    background:#1e3a8a;
    transform:translateY(-2px);
}

/* Message succès */
.success{
    background:#dcfce7;
    color:#166534;
    padding:10px;
    border-radius:8px;
    margin-bottom:15px;
    font-weight:bold;
}

</style>

<div class="container">

<?php if(isset($_GET['success'])): ?>
    <div class="success">
        Assignation effectuée avec succès
    </div>
<?php endif; ?>

<div class="grid">

    <!-- CLIENTS -->
    <div class="card">
        <h2>Clients → Agents</h2>

        <form method="POST">

            <div class="ligne-select">
                <span class="badge">Clients</span>

                <?php if(count($clients) > 0): ?>

                    <select name="client_id" required>
                        <?php foreach($clients as $c): ?>
                            <option value="<?= $c['id'] ?>">
                                <?= $c['nom'] ?> <?= $c['prenom'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                <?php else: ?>

                    <p class="aucun-message">
                        Aucun client disponible
                    </p>

                <?php endif; ?>
            </div>

            <div class="ligne-select">
                <span class="badge">Agents</span>

                <select name="agent_id" required>
                    <?php foreach($agents as $a): ?>
                        <option value="<?= $a['id'] ?>">
                            <?= $a['nom'] ?> <?= $a['prenom'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if(count($clients) > 0): ?>
                <button type="submit">Assigner client</button>
            <?php endif; ?>

        </form>
    </div>

    <!-- BAILLEURS -->
    <div class="card">
        <h2>Bailleurs → Agents</h2>

        <form method="POST">

            <div class="ligne-select">
                <span class="badge">Bailleurs</span>

                <?php if(count($bailleurs) > 0): ?>

                    <select name="bailleur_id" required>
                        <?php foreach($bailleurs as $b): ?>
                            <option value="<?= $b['id'] ?>">
                                <?= $b['nom'] ?> <?= $b['prenom'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                <?php else: ?>

                    <p style="color:red;font-weight:bold;">
                        Aucun bailleur disponible
                    </p>

                <?php endif; ?>
            </div>

            <div class="ligne-select">
                <span class="badge">Agents</span>

                <select name="agent_id" required>
                    <?php foreach($agents as $a): ?>
                        <option value="<?= $a['id'] ?>">
                            <?= $a['nom'] ?> <?= $a['prenom'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <?php if(count($bailleurs) > 0): ?>
                <button type="submit">Assigner bailleur</button>
            <?php endif; ?>

        </form>
    </div>

</div>

</div>

<?php include "footer.php"; ?>