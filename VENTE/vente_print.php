<?php require("../auth/session_check.php"); ?>
<?php
header('Content-Type: text/html; charset=utf-8');
require("../fpdf/fpdf.php");
require("../connexion.php");
mysqli_set_charset($con, "utf8");

$r = "SELECT v.*, c.nom, c.prenom
      FROM vente v
      LEFT JOIN client c ON v.idclient = c.idclient
      ORDER BY v.date_vente DESC";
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
$pdf->Cell(0, 10, utf8_decode('Liste des ventes'), 0, 1, 'C');
$pdf->Ln(3);

// Date
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 8, 'Date : ' . date("d/m/Y"), 0, 1, 'R');
$pdf->Ln(5);

// Header
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(52, 152, 219);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(15,  10, 'ID',           1, 0, 'C', true);
$pdf->Cell(70,  10, 'Client',       1, 0, 'C', true);
$pdf->Cell(35,  10, 'Date',         1, 0, 'C', true);
$pdf->Cell(40,  10, 'Total (MAD)',  1, 0, 'C', true);
$pdf->Cell(35,  10, 'Statut',       1, 0, 'C', true);
$pdf->Cell(82,  10, 'Remarques',    1, 1, 'C', true);

// Data
$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(0, 0, 0);
$fill = false;
$total_general = 0;
while ($data = mysqli_fetch_assoc($res)) {
    $pdf->SetFillColor(235, 245, 255);
    $pdf->Cell(15,  8, $data['idvente'],                                1, 0, 'C', $fill);
    $pdf->Cell(70,  8, utf8_decode($data['nom'].' '.$data['prenom']),   1, 0, 'L', $fill);
    $pdf->Cell(35,  8, $data['date_vente'],                             1, 0, 'C', $fill);
    $pdf->Cell(40,  8, number_format($data['total'], 2),                1, 0, 'C', $fill);
    $pdf->Cell(35,  8, utf8_decode($data['statut']),                    1, 0, 'C', $fill);
    $pdf->Cell(82,  8, utf8_decode($data['remarques']),                 1, 1, 'L', $fill);
    $total_general += $data['total'];
    $fill = !$fill;
}

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, utf8_decode('Nombre total de ventes : ') . $nombre, 0, 1, 'L');
$pdf->Cell(0, 8, 'Total général : ' . number_format($total_general, 2) . ' MAD', 0, 1, 'L');

mysqli_close($con);
$pdf->Output('I', 'liste_ventes.pdf');
exit;
?>