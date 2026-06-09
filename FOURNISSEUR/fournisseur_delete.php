<?php require("../auth/session_check.php"); ?>
<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "delete from fournisseur where idfournisseur = '".$id."'";
$res = mysqli_query($con, $r);
require("../fonctions.php");
redirection("fournisseur_list.php");

?>