<?php

require_once "database.php";
require_once "fpdf.php";

$pdf = new FPDF();
$pdf->AddPage();

$pdf->SetFont('Helvetica','B',16);
$pdf->Cell(190,10,'Liste des proprietes',0,1,'C');

$stmt = $pdo->query("SELECT * FROM proprietes");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

    $pdf->Ln(5);

    // TITRE
    $pdf->SetFont('Helvetica','B',12);
    $pdf->Cell(190,8,$row['titre'],0,1);

    // INFOS
    $pdf->SetFont('Helvetica','',10);
    $pdf->Cell(190,6,"Type : ".$row['type'],0,1);
    $pdf->Cell(190,6,"Prix : ".$row['prix'],0,1);
    $pdf->Cell(190,6,"Zone : ".$row['zone_geographique'],0,1);

    // IMAGE
    $imagePath = "uploads/".$row['photo'];

    if (!empty($row['photo']) && file_exists($imagePath)) {
        $pdf->Image($imagePath, 10, $pdf->GetY(), 60);
        $pdf->Ln(45); // espace après image
    } else {
        $pdf->Cell(190,6,"Image non disponible",0,1);
    }

    $pdf->Ln(5);
    $pdf->Cell(190,0,"---------------------------------------",0,1);
}

$pdf->Output("D", "proprietes.pdf");