-e <?php require("../auth/session_check.php"); ?>
<?php
extract($_POST);
require("../connexion.php");

$r = "INSERT INTO verre (idverre, nom, type, indice, traitement, prix, idmarque, idfournisseur, description) 
      VALUES ('".$idverre."', '".$nom."', '".$type."', '".$indice."', '".$traitement."', '".$prix."', '".$idmarque."', '".$idfournisseur."', '".$description."')";

mysqli_query($con, $r);

require("../fonctions.php");
redirection("verre_list.php");
?>