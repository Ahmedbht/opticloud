<?php
extract($_POST);
require("../connexion.php");

$r = "UPDATE facture SET
    date_facture  = '".$date_facture."',
    montant_total = '".$montant_total."',
    statut        = '".$statut."'
    WHERE idfacture = '".$id."'";

mysqli_query($con, $r);
require("../fonctions.php");
redirection("facture_list.php");
?>