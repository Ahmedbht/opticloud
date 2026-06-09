<?php
extract($_POST);
require("../connexion.php");

// Get total already paid
$r = "SELECT COALESCE(SUM(montant_paye),0) as total_paye FROM paiement WHERE idcommande = '".$idcommande."'";
$res = mysqli_query($con, $r);
$row = mysqli_fetch_assoc($res);
$total_paye_avant = $row['total_paye'];

$nouveau_total_paye = $total_paye_avant + $montant_paye;
$reste = $montant_total - $nouveau_total_paye;
$statut = ($reste <= 0) ? 'complet' : 'partiel';
$reste = max(0, $reste);

// Insert paiement
$r2 = "INSERT INTO paiement (idcommande, montant_total, montant_paye, reste, date_paiement, mode_paiement, statut, remarques)
       VALUES ('".$idcommande."', '".$montant_total."', '".$montant_paye."', '".$reste."', '".$date_paiement."', '".$mode_paiement."', '".$statut."', '".$remarques."')";
mysqli_query($con, $r2);

// If fully paid update commande statut + generate facture
if ($statut == 'complet') {
    mysqli_query($con, "UPDATE commande SET statut = 'livrée' WHERE idcommande = '".$idcommande."'");

    // Auto generate facture
    $r3 = "SELECT * FROM commande WHERE idcommande = '".$idcommande."'";
    $res3 = mysqli_query($con, $r3);
    $cmd = mysqli_fetch_assoc($res3);
    $r4 = "INSERT INTO facture (idcommande, idclient, date_facture, montant_total, statut)
           VALUES ('".$idcommande."', '".$cmd['idclient']."', '".date('Y-m-d')."', '".$montant_total."', 'générée')";
    mysqli_query($con, $r4);
}

require("../fonctions.php");
redirection("commande_paiement.php?id=".$idcommande);
?>