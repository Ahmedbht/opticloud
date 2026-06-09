<?php require("../auth/session_check.php"); ?>
<?php
header('Content-Type: text/html; charset=utf-8');
require("../fpdf/fpdf.php");
require("../connexion.php");
mysqli_set_charset($con, "utf8");

$r = "SELECT * FROM client ORDER BY nom, prenom";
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
$pdf->Cell(0, 10, utf8_decode('Liste des clients'), 0, 1, 'C');
$pdf->Ln(3);

// Date
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 8, 'Date : ' . date("d/m/Y"), 0, 1, 'R');
$pdf->Ln(5);

// Header
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(52, 152, 219);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(12, 10, 'ID',                1, 0, 'C', true);
$pdf->Cell(35, 10, 'Nom',               1, 0, 'C', true);
$pdf->Cell(35, 10, utf8_decode('Prénom'), 1, 0, 'C', true);
$pdf->Cell(30, 10, utf8_decode('Téléphone'), 1, 0, 'C', true);
$pdf->Cell(55, 10, 'Email',             1, 0, 'C', true);
$pdf->Cell(40, 10, 'Ville',             1, 0, 'C', true);
$pdf->Cell(30, 10, 'Naissance',         1, 0, 'C', true);
$pdf->Cell(20, 10, 'Sexe',              1, 1, 'C', true);

// Data
$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(0, 0, 0);
$fill = false;
while ($data = mysqli_fetch_assoc($res)) {
    $pdf->SetFillColor(235, 245, 255);
    $pdf->Cell(12, 8, $data['idclient'],                        1, 0, 'C', $fill);
    $pdf->Cell(35, 8, utf8_decode($data['nom']),                1, 0, 'L', $fill);
    $pdf->Cell(35, 8, utf8_decode($data['prenom']),             1, 0, 'L', $fill);
    $pdf->Cell(30, 8, $data['telephone'],                       1, 0, 'C', $fill);
    $pdf->Cell(55, 8, $data['email'],                           1, 0, 'L', $fill);
    $pdf->Cell(40, 8, utf8_decode($data['ville']),              1, 0, 'L', $fill);
    $pdf->Cell(30, 8, $data['date_naissance'],                  1, 0, 'C', $fill);
    $pdf->Cell(20, 8, utf8_decode($data['sexe']),               1, 1, 'C', $fill);
    $fill = !$fill;
}

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, utf8_decode('Nombre total de clients : ') . $nombre, 0, 1, 'L');

mysqli_close($con);
$pdf->Output('I', 'liste_clients.pdf');
exit;
?>