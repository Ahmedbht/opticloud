<?php require("../auth/session_check.php"); ?>
<?php
header('Content-Type: text/html; charset=utf-8');
require("../fpdf/fpdf.php");
require("../connexion.php");
mysqli_set_charset($con, "utf8");

$r = "SELECT l.*, ma.nom AS nom_marque, f.nom AS nom_fournisseur
      FROM lentille l
      LEFT JOIN marque ma ON l.marque = ma.idmarque
      LEFT JOIN fournisseur f ON l.idfournisseur = f.idfournisseur
      ORDER BY l.idlentille";
$res = mysqli_query($con, $r);
$nombre = mysqli_num_rows($res);

class PDF extends FPDF
{
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 9);
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

$pdf = new PDF('L', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->AddPage();

// Title
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, utf8_decode('Liste des lentilles'), 0, 1, 'C');
$pdf->Ln(3);

// Date
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 8, 'Date : ' . date("d/m/Y"), 0, 1, 'R');
$pdf->Ln(5);

// Header
$pdf->SetFont('Arial', 'B', 8);
$pdf->SetFillColor(52, 152, 219);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(18, 10, 'ID',             1, 0, 'C', true);
$pdf->Cell(35, 10, 'Nom',            1, 0, 'C', true);
$pdf->Cell(28, 10, 'Marque',         1, 0, 'C', true);
$pdf->Cell(24, 10, 'Type',           1, 0, 'C', true);
$pdf->Cell(28, 10, utf8_decode('Matériau'),     1, 0, 'C', true);
$pdf->Cell(22, 10, 'Correction',     1, 0, 'C', true);
$pdf->Cell(18, 10, utf8_decode('Diam.'),        1, 0, 'C', true);
$pdf->Cell(18, 10, 'Rayon',          1, 0, 'C', true);
$pdf->Cell(18, 10, 'P.min',          1, 0, 'C', true);
$pdf->Cell(18, 10, 'P.max',          1, 0, 'C', true);
$pdf->Cell(20, 10, 'Prix',           1, 0, 'C', true);
$pdf->Cell(15, 10, 'Stock',          1, 0, 'C', true);
$pdf->Cell(35, 10, 'Fournisseur',    1, 1, 'C', true);

// Data
$pdf->SetFont('Arial', '', 7);
$pdf->SetTextColor(0, 0, 0);
$fill = false;
while ($data = mysqli_fetch_assoc($res)) {
    $pdf->SetFillColor(235, 245, 255);
    $pdf->Cell(18, 8, $data['idlentille'],                      1, 0, 'C', $fill);
    $pdf->Cell(35, 8, utf8_decode($data['nom']),                1, 0, 'L', $fill);
    $pdf->Cell(28, 8, utf8_decode($data['nom_marque']),         1, 0, 'L', $fill);
    $pdf->Cell(24, 8, utf8_decode($data['type']),               1, 0, 'C', $fill);
    $pdf->Cell(28, 8, utf8_decode($data['materiau']),           1, 0, 'L', $fill);
    $pdf->Cell(22, 8, utf8_decode($data['correction']),         1, 0, 'C', $fill);
    $pdf->Cell(18, 8, $data['diametre'],                        1, 0, 'C', $fill);
    $pdf->Cell(18, 8, $data['rayon_courbure'],                  1, 0, 'C', $fill);
    $pdf->Cell(18, 8, $data['puissance_min'],                   1, 0, 'C', $fill);
    $pdf->Cell(18, 8, $data['puissance_max'],                   1, 0, 'C', $fill);
    $pdf->Cell(20, 8, number_format($data['prix'], 2),          1, 0, 'C', $fill);
    $pdf->Cell(15, 8, $data['stock'],                           1, 0, 'C', $fill);
    $pdf->Cell(35, 8, utf8_decode($data['nom_fournisseur']),    1, 1, 'L', $fill);
    $fill = !$fill;
}

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, utf8_decode('Nombre total de lentilles : ') . $nombre, 0, 1, 'L');

mysqli_close($con);
$pdf->Output('I', 'liste_lentilles.pdf');
exit;
?>