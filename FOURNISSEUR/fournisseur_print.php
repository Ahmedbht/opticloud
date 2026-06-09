<?php require("../auth/session_check.php"); ?>
<?php
// Encodage
header('Content-Type: text/html; charset=utf-8');

// Inclure FPDF et connexion
require("../fpdf/fpdf.php");
require("../connexion.php");

// Requête pour tous les fournisseurs
$r = "SELECT * FROM fournisseur ORDER BY idfournisseur";
$res = mysqli_query($con, $r);
$nombre = mysqli_num_rows($res);

// Classe personnalisée pour Footer
class PDF extends FPDF
{
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial','I',9);
        $this->Cell(0,10,'Page '.$this->PageNo().' / {nb}',0,0,'C');
    }
}

// Création PDF en mode paysage
$pdf = new PDF('L','mm','A4');
$pdf->AliasNbPages();
$pdf->AddPage();

// ===== Titre =====
$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0,10,'Liste des Fournisseurs',0,1,'C');
$pdf->Ln(3);

// Date
$pdf->SetFont('Arial','',10);
$pdf->Cell(0,8,'Date : '.date("d/m/Y"),0,1,'R');
$pdf->Ln(5);

// ===== En-tête tableau =====
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(52, 152, 219); // Bleu moderne
$pdf->SetTextColor(255,255,255);

// Largeur des colonnes adaptées au mode paysage
$w = array(15, 50, 45, 40, 40, 60); // ID, Nom, Responsable, Ville, Tel, Email

$pdf->Cell($w[0],10,'ID',1,0,'C',true);
$pdf->Cell($w[1],10,'Nom',1,0,'C',true);
$pdf->Cell($w[2],10,'Responsable',1,0,'C',true);
$pdf->Cell($w[3],10,'Ville',1,0,'C',true);
$pdf->Cell($w[4],10,'Telephone',1,0,'C',true);
$pdf->Cell($w[5],10,'Email',1,1,'C',true);

// ===== Données =====
$pdf->SetFont('Arial','',11);
$pdf->SetTextColor(0,0,0);

while ($data = mysqli_fetch_assoc($res))
{
    $pdf->Cell($w[0],8,$data['idfournisseur'],1,0,'C');
    $pdf->Cell($w[1],8,$data['nom'],1,0,'L');
    $pdf->Cell($w[2],8,$data['responsable'],1,0,'L');
    $pdf->Cell($w[3],8,$data['ville'],1,0,'L');
    $pdf->Cell($w[4],8,$data['telephone'],1,0,'C');
    $pdf->Cell($w[5],8,$data['email'],1,1,'L');
}

// ===== Total =====
$pdf->Ln(5);
$pdf->SetFont('Arial','B',11);
$pdf->Cell(0,8,'Nombre total de fournisseurs : '.$nombre,0,1,'L');

// Fermeture connexion
mysqli_close($con);

// Affichage PDF
$pdf->Output('I', 'liste_fournisseurs.pdf');
exit;
?>