<?php require("../auth/session_check.php"); ?>
<?php
header('Content-Type: text/html; charset=utf-8');
require("../fpdf/fpdf.php");
require("../connexion.php");
mysqli_set_charset($con, "utf8");

$r = "SELECT v.*, m.nom AS nom_marque, f.nom AS nom_fournisseur
      FROM verre v
      LEFT JOIN marque m ON v.idmarque = m.idmarque
      LEFT JOIN fournisseur f ON v.idfournisseur = f.idfournisseur
      ORDER BY v.idverre";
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
$pdf->Cell(0, 10, utf8_decode('Liste des verres'), 0, 1, 'C');
$pdf->Ln(3);

// Date
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 8, 'Date : ' . date("d/m/Y"), 0, 1, 'R');
$pdf->Ln(5);

// Header
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(52, 152, 219);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(20, 10, 'ID',           1, 0, 'C', true);
$pdf->Cell(45, 10, 'Nom',          1, 0, 'C', true);
$pdf->Cell(28, 10, 'Type',         1, 0, 'C', true);
$pdf->Cell(20, 10, 'Indice',       1, 0, 'C', true);
$pdf->Cell(30, 10, 'Traitement',   1, 0, 'C', true);
$pdf->Cell(25, 10, 'Prix (MAD)',   1, 0, 'C', true);
$pdf->Cell(35, 10, 'Marque',       1, 0, 'C', true);
$pdf->Cell(40, 10, 'Fournisseur',  1, 0, 'C', true);
$pdf->Cell(44, 10, 'Description',  1, 1, 'C', true);

// Data
$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(0, 0, 0);
$fill = false;
while ($data = mysqli_fetch_assoc($res)) {
    $pdf->SetFillColor(235, 245, 255);
    $pdf->Cell(20, 8, $data['idverre'],                         1, 0, 'C', $fill);
    $pdf->Cell(45, 8, utf8_decode($data['nom']),                1, 0, 'L', $fill);
    $pdf->Cell(28, 8, utf8_decode($data['type']),               1, 0, 'L', $fill);
    $pdf->Cell(20, 8, $data['indice'],                          1, 0, 'C', $fill);
    $pdf->Cell(30, 8, utf8_decode($data['traitement']),         1, 0, 'L', $fill);
    $pdf->Cell(25, 8, number_format($data['prix'], 2),          1, 0, 'C', $fill);
    $pdf->Cell(35, 8, utf8_decode($data['nom_marque']),         1, 0, 'L', $fill);
    $pdf->Cell(40, 8, utf8_decode($data['nom_fournisseur']),    1, 0, 'L', $fill);
    $pdf->Cell(44, 8, utf8_decode($data['description']),        1, 1, 'L', $fill);
    $fill = !$fill;
}

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, utf8_decode('Nombre total de verres : ') . $nombre, 0, 1, 'L');

mysqli_close($con);
$pdf->Output('I', 'liste_verres.pdf');
exit;
?>