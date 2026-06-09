<?php require("../auth/session_check.php"); ?>
<?php
$id = $_GET['id'];
require("../connexion.php");

$r = "DELETE FROM categorie WHERE idcategorie = '".$id."'";
mysqli_query($con, $r);

require("../fonctions.php");
redirection("categorie_list.php");
?>