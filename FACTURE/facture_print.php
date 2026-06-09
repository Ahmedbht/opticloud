<?php
header('Content-Type: text/html; charset=utf-8');
require("../fpdf/fpdf.php");
require("../connexion.php");
mysqli_set_charset($con, "utf8");

$id = $_GET['id'];

$r = "SELECT f.*, c.nom, c.prenom, c.telephone, c.email, c.adresse, c.ville
      FROM facture f
      LEFT JOIN client c ON f.idclient = c.idclient
      WHERE f.idfacture = '".$id."'";
$res = mysqli_query($con, $r);
$facture = mysqli_fetch_assoc($res);

$r2 = "SELECT dd.*, co.date_commande
       FROM detail_devis dd
       LEFT JOIN devis d ON dd.iddevis = d.iddevis
       LEFT JOIN commande co ON co.iddevis = d.iddevis
       WHERE co.idcommande = '".$facture['idcommande']."'";
$res2 = mysqli_query($con, $r2);

$r3 = "SELECT * FROM paiement WHERE idcommande = '".$facture['idcommande']."'";
$res3 = mysqli_query($con, $r3);

class PDF extends FPDF {
    function Header() {
        $this->SetFillColor(13, 59, 110);
        $this->Rect(0, 0, 210, 40, 'F');
        $this->SetFont('Arial', 'B', 22);
        $this->SetTextColor(255, 255, 255);
        $this->SetY(10);
        $this->Cell(0, 12, 'OPTICLOUD', 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 6, utf8_decode('Gestion Optique Professionnelle'), 0, 1, 'C');
        $this->Ln(5);
        $this->SetTextColor(0, 0, 0);
    }
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(150, 150, 150);
        $this->Cell(0, 10, utf8_decode('OptiCloud — Facture générée automatiquement — Page ').$this->PageNo().'/{nb}', 0, 0, 'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();

// Facture info
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetFillColor(240, 244, 248);
$pdf->SetTextColor(13, 59, 110);
$pdf->Cell(0, 10, utf8_decode('FACTURE #'.$facture['idfacture']), 0, 1, 'L', true);
$pdf->Ln(3);

// Client + Date info
$pdf->SetFont('Arial', '', 10);
$pdf->SetTextColor(0, 0, 0);
$pdf->SetFillColor(248, 250, 252);

$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(95, 7, utf8_decode('Informations client'), 1, 0, 'L', true);
$pdf->Cell(95, 7, utf8_decode('Informations facture'), 1, 1, 'L', true);

$pdf->SetFont('Arial', '', 9);
$pdf->Cell(95, 6, utf8_decode('Nom : ').$facture['nom'].' '.$facture['prenom'], 1, 0, 'L');
$pdf->Cell(95, 6, utf8_decode('N° Facture : #').$facture['idfacture'], 1, 1, 'L');
$pdf->Cell(95, 6, utf8_decode('Tél : ').$facture['telephone'], 1, 0, 'L');
$pdf->Cell(95, 6, utf8_decode('Date : ').$facture['date_facture'], 1, 1, 'L');
$pdf->Cell(95, 6, utf8_decode('Email : ').$facture['email'], 1, 0, 'L');
$pdf->Cell(95, 6, utf8_decode('Commande #').$facture['idcommande'], 1, 1, 'L');
$pdf->Cell(95, 6, utf8_decode('Ville : ').$facture['ville'], 1, 0, 'L');
$pdf->Cell(95, 6, utf8_decode('Statut : ').$facture['statut'], 1, 1, 'L');
$pdf->Ln(6);

// Products table
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(13, 59, 110);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(15,  8, '#',            1, 0, 'C', true);
$pdf->Cell(50,  8, 'Type produit', 1, 0, 'C', true);
$pdf->Cell(45,  8, 'ID Produit',   1, 0, 'C', true);
$pdf->Cell(25,  8, utf8_decode('Qté'), 1, 0, 'C', true);
$pdf->Cell(30,  8, 'Prix unit.',   1, 0, 'C', true);
$pdf->Cell(30,  8, 'Sous-total',   1, 1, 'C', true);

$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(0, 0, 0);
$i = 1; $fill = false;
while ($det = mysqli_fetch_assoc($res2)) {
    $pdf->SetFillColor(248, 250, 252);
    $pdf->Cell(15, 7, $i++,                                         1, 0, 'C', $fill);
    $pdf->Cell(50, 7, utf8_decode($det['type_produit']),            1, 0, 'L', $fill);
    $pdf->Cell(45, 7, $det['idproduit'],                            1, 0, 'L', $fill);
    $pdf->Cell(25, 7, $det['quantite'],                             1, 0, 'C', $fill);
    $pdf->Cell(30, 7, number_format($det['prix_unitaire'],2).' MAD',1, 0, 'C', $fill);
    $pdf->Cell(30, 7, number_format($det['sous_total'],2).' MAD',   1, 1, 'C', $fill);
    $fill = !$fill;
}

// Total
$pdf->SetFont('Arial', 'B', 11);
$pdf->SetFillColor(13, 59, 110);
$pdf->SetTextColor(255, 255, 255);
$pdf->Cell(165, 8, 'TOTAL', 1, 0, 'R', true);
$pdf->Cell(30,  8, number_format($facture['montant_total'],2).' MAD', 1, 1, 'C', true);
$pdf->Ln(6);

// Payments
$pdf->SetTextColor(0,0,0);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetFillColor(240, 244, 248);
$pdf->Cell(0, 8, utf8_decode('Historique des paiements'), 1, 1, 'L', true);
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetFillColor(13, 59, 110);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(40, 7, 'Date',           1, 0, 'C', true);
$pdf->Cell(40, 7, utf8_decode('Montant payé'), 1, 0, 'C', true);
$pdf->Cell(40, 7, 'Reste',          1, 0, 'C', true);
$pdf->Cell(40, 7, 'Mode',           1, 0, 'C', true);
$pdf->Cell(35, 7, 'Statut',         1, 1, 'C', true);

$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(0,0,0);
while ($p = mysqli_fetch_assoc($res3)) {
    $pdf->Cell(40, 6, $p['date_paiement'],                          1, 0, 'C');
    $pdf->Cell(40, 6, number_format($p['montant_paye'],2).' MAD',   1, 0, 'C');
    $pdf->Cell(40, 6, number_format($p['reste'],2).' MAD',          1, 0, 'C');
    $pdf->Cell(40, 6, utf8_decode($p['mode_paiement']),             1, 0, 'C');
    $pdf->Cell(35, 6, $p['statut'],                                 1, 1, 'C');
}

mysqli_close($con);
$pdf->Output('I', 'facture_'.$id.'.pdf');
exit;
?>