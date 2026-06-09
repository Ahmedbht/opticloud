<?php
extract($_POST);
require("../connexion.php");

$r = "UPDATE devis SET
    idclient   = '".$idclient."',
    date_devis = '".$date_devis."',
    total      = '".$total."',
    statut     = '".$statut."',
    remarques  = '".$remarques."'
    WHERE iddevis = '".$id."'";

mysqli_query($con, $r);
require("../fonctions.php");
redirection("devis_list.php");
?>