<?php require("../auth/session_check.php"); ?>
<?php
extract($_POST);
require("../connexion.php");

$r = "UPDATE vente SET
    idclient   = '".$idclient."',
    date_vente = '".$date_vente."',
    statut     = '".$statut."',
    remarques  = '".$remarques."'
    WHERE idvente = '".$id."'";

mysqli_query($con, $r);

require("../fonctions.php");
redirection("vente_list.php");
?>