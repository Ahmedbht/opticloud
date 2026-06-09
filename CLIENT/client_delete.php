<?php require("../auth/session_check.php"); ?>
<?php
$id = $_GET['id'];
require("../connexion.php");

$r = "DELETE FROM client WHERE idclient = '".$id."'";
mysqli_query($con, $r);

require("../fonctions.php");
redirection("client_list.php");
?>