<?php require("../auth/session_check.php"); ?>
<?php
extract($_POST);
require("../connexion.php");

$r = "INSERT INTO categorie VALUES ('".$idcategorie."', '".$nomcategorie."')";
mysqli_query($con, $r);

require("../fonctions.php");
redirection("categorie_list.php");
?>