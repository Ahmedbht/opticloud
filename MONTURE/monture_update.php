<?php require("../auth/session_check.php"); ?>
<?php
extract($_POST);
require("../connexion.php");

$r = "UPDATE monture SET
    reference     = '".$reference."',
    modele        = '".$modele."',
    couleur       = '".$couleur."',
    materiau      = '".$materiau."',
    genre         = '".$genre."',
    prix          = '".$prix."',
    stock         = '".$stock."',
    idmarque      = '".$idmarque."',
    idfournisseur = '".$idfournisseur."',
    idcategorie   = '".$idcategorie."',
    description   = '".$description."'
    WHERE idmonture = '".$id."'";

mysqli_query($con, $r);

require("../fonctions.php");
redirection("monture_list.php");
?>