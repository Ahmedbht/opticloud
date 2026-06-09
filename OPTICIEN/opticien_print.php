<?php
header('Content-Type: text/html; charset=utf-8');

require("../fpdf/fpdf.php");
require("../connexion.php");

mysqli_set_charset($con,"utf8");

$r = "SELECT * FROM verre ORDER BY idverre";
$res = mysqli_query($con,$r);
$nombre = mysqli_num_rows($res);

class PDF extends FPDF
{
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',9);
        $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

$pdf = new PDF('L','mm','A4');
$pdf->AliasNbPages();
$pdf->AddPage();

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,utf8_decode('Liste des verres'),0,1,'C');

$pdf->Ln(3);

$pdf->SetFont('Arial','',10);
$pdf->Cell(0,8,'Date : '.date("d/m/Y"),0,1,'R');

$pdf->Ln(5);

/* Table header */
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(52,152,219);
$pdf->SetTextColor(255,255,255);

$pdf->Cell(30,10,'ID',1,0,'C',true);
$pdf->Cell(60,10,'Nom',1,0,'C',true);
$pdf->Cell(40,10,'Type',1,0,'C',true);
$pdf->Cell(30,10,'Indice',1,0,'C',true);
$pdf->Cell(40,10,'Traitement',1,0,'C',true);
$pdf->Cell(30,10,'Prix',1,0,'C',true);
$pdf->Cell(40,10,'Code Fournisseur',1,0,'C',true);
$pdf->Cell(70,10,'Description',1,1,'C',true);

$pdf->SetFont('Arial','',11);
$pdf->SetTextColor(0,0,0);

/* Table data */
while($data = mysqli_fetch_assoc($res))
{
    $pdf->Cell(30,8,$data['idverre'],1,0,'C');
    $pdf->Cell(60,8,utf8_decode($data['nom']),1,0,'L');
    $pdf->Cell(40,8,utf8_decode($data['type']),1,0,'L');
    $pdf->Cell(30,8,$data['indice'],1,0,'C');
    $pdf->Cell(40,8,utf8_decode($data['traitement']),1,0,'L');
    $pdf->Cell(30,8,$data['prix'],1,0,'C');
    $pdf->Cell(40,8,$data['idmarque'],1,0,'C');
    $pdf->Cell(70,8,utf8_decode($data['description']),1,1,'L');
}

$pdf->Ln(5);

$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'Nombre total de verres : '.$nombre,0,1,'L');

mysqli_close($con);

$pdf->Output('I','liste_verres.pdf');
exit;
?>
