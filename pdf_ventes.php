<?php

session_start();

include("connexion.php");

require('fpdf/fpdf.php');

$date1 = $_POST['date1'];
$date2 = $_POST['date2'];

$sql = "SELECT
            v.codevente,
            c.nom,
            c.prenom,
            v.datevente,
            v.montanttotal
        FROM vente v
        INNER JOIN client c
        ON v.codeclient = c.codeclient
        WHERE v.datevente BETWEEN ? AND ?";

$stmt = $conn->prepare($sql);
$stmt->execute([$date1,$date2]);

$ventes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pdf = new FPDF();

$pdf->AddPage();

$pdf->SetFont('Arial','B',14);

$pdf->Cell(
190,
10,
'Liste des ventes',
0,
1,
'C'
);

$pdf->Ln(5);

$pdf->SetFont('Arial','B',10);

$pdf->Cell(25,10,'Code',1);
$pdf->Cell(50,10,'Client',1);
$pdf->Cell(40,10,'Date',1);
$pdf->Cell(40,10,'Montant',1);

$pdf->Ln();

$pdf->SetFont('Arial','',10);

foreach($ventes as $v)
{

$client =
$v['nom']." ".$v['prenom'];

$pdf->Cell(25,10,$v['codevente'],1);
$pdf->Cell(50,10,$client,1);
$pdf->Cell(40,10,$v['datevente'],1);
$pdf->Cell(40,10,$v['montanttotal'],1);

$pdf->Ln();

}

$pdf->Output();

?>