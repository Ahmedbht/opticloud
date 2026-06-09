<?php require("../auth/session_check.php"); ?>
<?php
$id = $_GET['id'];
require("../connexion.php");

$r = "DELETE FROM lentille WHERE idlentille = '".$id."'";
mysqli_query($con, $r);

require("../fonctions.php");
redirection("lentille_list.php");
?>