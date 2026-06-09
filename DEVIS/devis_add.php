<?php
extract($_POST);
require("../connexion.php");

$idordonnance = ($idordonnance != '') ? "'".$idordonnance."'" : "NULL";

$r = "INSERT INTO devis (idclient, idordonnance, date_devis, total, statut, remarques)
      VALUES ('".$idclient."', ".$idordonnance.", '".$date_devis."', '".$total."', '".$statut."', '".$remarques."')";
mysqli_query($con, $r);
$iddevis = mysqli_insert_id($con);

for ($i = 0; $i < count($type_produit); $i++) {
    $st = $quantite[$i] * $prix_unitaire[$i];
    $r2 = "INSERT INTO detail_devis (iddevis, type_produit, idproduit, quantite, prix_unitaire, sous_total)
           VALUES ('".$iddevis."', '".$type_produit[$i]."', '".$idproduit[$i]."', '".$quantite[$i]."', '".$prix_unitaire[$i]."', '".$st."')";
    mysqli_query($con, $r2);
}

require("../fonctions.php");
redirection("devis_list.php");
?>