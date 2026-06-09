<?php require("../auth/session_check.php"); ?>
<?php
$id = $_GET['id'];
require("../connexion.php");

$r = "DELETE FROM ordonnance WHERE idordonnance = '".$id."'";
mysqli_query($con, $r);

require("../fonctions.php");
redirection("ordonnance_list.php");
?>