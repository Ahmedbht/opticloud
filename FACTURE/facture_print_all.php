<?php
header('Content-Type: text/html; charset=utf-8');
require("../fpdf/fpdf.php");
require("../connexion.php");
mysqli_set_charset($con, "utf8");

$r = "SELECT f.*, c.nom, c.prenom FROM facture f LEFT JOIN client c ON f.idclient = c.idclient ORDER BY f.date_facture DESC";
$res = mysqli_query($con, $r);
$nombre = mysqli_num_rows($res);

class PDF extends FPDF {
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 9);
        $this->Cell(0, 10, 'Page '.$this->PageNo().'/{nb}', 0, 0, 'C');
    }
}

$pdf = new PDF('L', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, utf8_decode('Liste des factures'), 0, 1, 'C');
$pdf->Ln(3);
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 8, 'Date : '.date("d/m/Y"), 0, 1, 'R');
$pdf->Ln(5);

$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(52, 152, 219);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(20,  10, 'ID',          1, 0, 'C', true);
$pdf->Cell(70,  10, 'Client',      1, 0, 'C', true);
$pdf->Cell(30,  10, 'Commande',    1, 0, 'C', true);
$pdf->Cell(35,  10, 'Date',        1, 0, 'C', true);
$pdf->Cell(50,  10, 'Montant',     1, 0, 'C', true);
$pdf->Cell(72,  10, 'Statut',      1, 1, 'C', true);

$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(0, 0, 0);
$fill = false;
while ($d = mysqli_fetch_assoc($res)) {
    $pdf->SetFillColor(235, 245, 255);
    $pdf->Cell(20,  8, $d['idfacture'],                             1, 0, 'C', $fill);
    $pdf->Cell(70,  8, utf8_decode($d['nom'].' '.$d['prenom']),     1, 0, 'L', $fill);
    $pdf->Cell(30,  8, '#'.$d['idcommande'],                        1, 0, 'C', $fill);
    $pdf->Cell(35,  8, $d['date_facture'],                          1, 0, 'C', $fill);
    $pdf->Cell(50,  8, number_format($d['montant_total'],2).' MAD', 1, 0, 'C', $fill);
    $pdf->Cell(72,  8, utf8_decode($d['statut']),                   1, 1, 'L', $fill);
    $fill = !$fill;
}

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, utf8_decode('Nombre total de factures : ').$nombre, 0, 1, 'L');

mysqli_close($con);
$pdf->Output('I', 'liste_factures.pdf');
exit;
?>