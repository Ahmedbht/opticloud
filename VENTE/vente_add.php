<?php require("../auth/session_check.php"); ?>
<?php
extract($_POST);
require("../connexion.php");

// Insert vente
$r = "INSERT INTO vente (idclient, date_vente, total, statut, remarques)
      VALUES ('".$idclient."', '".$date_vente."', '".$total."', '".$statut."', '".$remarques."')";
mysqli_query($con, $r);
$idvente = mysqli_insert_id($con);

// Insert detail_vente lines
for ($i = 0; $i < count($type_produit); $i++) {
    $st = $quantite[$i] * $prix_unitaire[$i];
    $r2 = "INSERT INTO detail_vente (idvente, type_produit, idproduit, quantite, prix_unitaire, sous_total)
           VALUES ('".$idvente."', '".$type_produit[$i]."', '".$idproduit[$i]."', '".$quantite[$i]."', '".$prix_unitaire[$i]."', '".$st."')";
    mysqli_query($con, $r2);
}

require("../fonctions.php");
redirection("vente_list.php");
?>