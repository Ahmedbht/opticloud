<?php require("../auth/session_check.php"); ?>
<?php
header('Content-Type: text/html; charset=utf-8');
require("../fpdf/fpdf.php");
require("../connexion.php");
mysqli_set_charset($con, "utf8");

$r = "SELECT o.*, c.nom, c.prenom
      FROM ordonnance o
      LEFT JOIN client c ON o.idclient = c.idclient
      ORDER BY o.date_ordonnance DESC";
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
$pdf->Cell(0, 10, utf8_decode('Liste des ordonnances'), 0, 1, 'C');
$pdf->Ln(3);

// Date
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 8, 'Date : ' . date("d/m/Y"), 0, 1, 'R');
$pdf->Ln(5);

// Header row 1
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetFillColor(52, 152, 219);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(12, 8, 'ID',       1, 0, 'C', true);
$pdf->Cell(40, 8, 'Client',   1, 0, 'C', true);
$pdf->Cell(35, 8, utf8_decode('Médecin'), 1, 0, 'C', true);
$pdf->Cell(25, 8, 'Date',     1, 0, 'C', true);
$pdf->SetFillColor(0, 150, 200);
$pdf->Cell(15, 8, 'OD Sph',   1, 0, 'C', true);
$pdf->Cell(15, 8, 'OD Cyl',   1, 0, 'C', true);
$pdf->Cell(15, 8, 'OD Axe',   1, 0, 'C', true);
$pdf->Cell(15, 8, 'OD Add',   1, 0, 'C', true);
$pdf->SetFillColor(0, 150, 100);
$pdf->Cell(15, 8, 'OG Sph',   1, 0, 'C', true);
$pdf->Cell(15, 8, 'OG Cyl',   1, 0, 'C', true);
$pdf->Cell(15, 8, 'OG Axe',   1, 0, 'C', true);
$pdf->Cell(15, 8, 'OG Add',   1, 0, 'C', true);
$pdf->SetFillColor(52, 152, 219);
$pdf->Cell(50, 8, 'Remarques',1, 1, 'C', true);

// Data
$pdf->SetFont('Arial', '', 8);
$pdf->SetTextColor(0, 0, 0);
$fill = false;
while ($data = mysqli_fetch_assoc($res)) {
    $pdf->SetFillColor(235, 245, 255);
    $pdf->Cell(12, 7, $data['idordonnance'],                        1, 0, 'C', $fill);
    $pdf->Cell(40, 7, utf8_decode($data['nom'].' '.$data['prenom']),1, 0, 'L', $fill);
    $pdf->Cell(35, 7, utf8_decode($data['medecin']),                1, 0, 'L', $fill);
    $pdf->Cell(25, 7, $data['date_ordonnance'],                     1, 0, 'C', $fill);
    $pdf->Cell(15, 7, $data['od_sphere'],                           1, 0, 'C', $fill);
    $pdf->Cell(15, 7, $data['od_cylindre'],                         1, 0, 'C', $fill);
    $pdf->Cell(15, 7, $data['od_axe'],                              1, 0, 'C', $fill);
    $pdf->Cell(15, 7, $data['od_addition'],                         1, 0, 'C', $fill);
    $pdf->Cell(15, 7, $data['og_sphere'],                           1, 0, 'C', $fill);
    $pdf->Cell(15, 7, $data['og_cylindre'],                         1, 0, 'C', $fill);
    $pdf->Cell(15, 7, $data['og_axe'],                              1, 0, 'C', $fill);
    $pdf->Cell(15, 7, $data['og_addition'],                         1, 0, 'C', $fill);
    $pdf->Cell(50, 7, utf8_decode($data['remarques']),              1, 1, 'L', $fill);
    $fill = !$fill;
}

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, utf8_decode("Nombre total d'ordonnances : ") . $nombre, 0, 1, 'L');

mysqli_close($con);
$pdf->Output('I', 'liste_ordonnances.pdf');
exit;
?>