<?php
require_once "database.php";

if(isset($_GET['id']) && isset($_GET['type'])){

    $id = $_GET['id'];
    $type = $_GET['type'];

    if($type == "client"){

        $stmt = $pdo->prepare("
            DELETE FROM assignations
            WHERE client_id = ?
        ");
        $stmt->execute([$id]);

    } else if($type == "bailleur"){

        $stmt = $pdo->prepare("
            DELETE FROM assignations
            WHERE bailleur_id = ?
        ");
        $stmt->execute([$id]);
    }

    header("Location: assignation.php?id=".$id);
    exit();
}