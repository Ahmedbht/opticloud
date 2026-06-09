<?php require("../auth/session_check.php"); ?>
<?php
$id = $_GET['id'];
require("../connexion.php");

$r = "DELETE FROM monture WHERE idmonture = '".$id."'";
mysqli_query($con, $r);

require("../fonctions.php");
redirection("monture_list.php");
?>