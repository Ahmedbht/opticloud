<?php require("../auth/session_check.php"); ?>
<?php
extract($_POST);
require("../connexion.php");

$r = "UPDATE verre SET
    nom           = '".$nom."',
    type          = '".$type."',
    indice        = '".$indice."',
    traitement    = '".$traitement."',
    prix          = '".$prix."',
    idmarque      = '".$idmarque."',
    idfournisseur = '".$idfournisseur."',
    description   = '".$description."'
    WHERE idverre = '".$id."'";

mysqli_query($con, $r);

require("../fonctions.php");
redirection("verre_list.php");
?>