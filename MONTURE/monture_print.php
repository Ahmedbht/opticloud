<?php require("../auth/session_check.php"); ?>
<?php
header('Content-Type: text/html; charset=utf-8');
require("../fpdf/fpdf.php");
require("../connexion.php");
mysqli_set_charset($con, "utf8");

$r = "SELECT mo.*, ma.nom AS nom_marque, f.nom AS nom_fournisseur, c.nomcategorie
      FROM monture mo
      LEFT JOIN marque ma ON mo.idmarque = ma.idmarque
      LEFT JOIN fournisseur f ON mo.idfournisseur = f.idfournisseur
      LEFT JOIN categorie c ON mo.idcategorie = c.idcategorie
      ORDER BY mo.idmonture";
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
$pdf->Cell(0, 10, utf8_decode('Liste des montures'), 0, 1, 'C');
$pdf->Ln(3);

// Date
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 8, 'Date : ' . date("d/m/Y"), 0, 1, 'R');
$pdf->Ln(5);

// Header
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetFillColor(52, 152, 219);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(12, 10, 'ID',           1, 0, 'C', true);
$pdf->Cell(22, 10, utf8_decode('Réf.'),        1, 0, 'C', true);
$pdf->Cell(35, 10, utf8_decode('Modèle'),      1, 0, 'C', true);
$pdf->Cell(22, 10, 'Couleur',      1, 0, 'C', true);
$pdf->Cell(22, 10, utf8_decode('Matériau'),    1, 0, 'C', true);
$pdf->Cell(18, 10, 'Genre',        1, 0, 'C', true);
$pdf->Cell(22, 10, 'Prix (MAD)',   1, 0, 'C', true);
$pdf->Cell(15, 10, 'Stock',        1, 0, 'C', true);
$pdf->Cell(28, 10, 'Marque',       1, 0, 'C', true);
$pdf->Cell(32, 10, 'Fournisseur',  1, 0, 'C', true);
$pdf->Cell(32, 10, utf8_decode('Catégorie'),   1, 1, 'C', true);

// Data
$pdf->SetFont('Arial', '', 8);
$pdf->SetTextColor(0, 0, 0);
$fill = false;
while ($data = mysqli_fetch_assoc($res)) {
    $pdf->SetFillColor(235, 245, 255);
    $pdf->Cell(12, 8, $data['idmonture'],                        1, 0, 'C', $fill);
    $pdf->Cell(22, 8, $data['reference'],                        1, 0, 'C', $fill);
    $pdf->Cell(35, 8, utf8_decode($data['modele']),              1, 0, 'L', $fill);
    $pdf->Cell(22, 8, utf8_decode($data['couleur']),             1, 0, 'L', $fill);
    $pdf->Cell(22, 8, utf8_decode($data['materiau']),            1, 0, 'L', $fill);
    $pdf->Cell(18, 8, utf8_decode($data['genre']),               1, 0, 'C', $fill);
    $pdf->Cell(22, 8, number_format($data['prix'], 2),           1, 0, 'C', $fill);
    $pdf->Cell(15, 8, $data['stock'],                            1, 0, 'C', $fill);
    $pdf->Cell(28, 8, utf8_decode($data['nom_marque']),          1, 0, 'L', $fill);
    $pdf->Cell(32, 8, utf8_decode($data['nom_fournisseur']),     1, 0, 'L', $fill);
    $pdf->Cell(32, 8, utf8_decode($data['nomcategorie']),        1, 1, 'L', $fill);
    $fill = !$fill;
}

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 11);
$pdf->Cell(0, 8, utf8_decode('Nombre total de montures : ') . $nombre, 0, 1, 'L');

mysqli_close($con);
$pdf->Output('I', 'liste_montures.pdf');
exit;
?>