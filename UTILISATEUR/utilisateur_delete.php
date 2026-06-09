-e <?php require("../auth/session_check.php"); ?>
<?php
$id = $_GET['id'];
require("../connexion.php");

$r = "DELETE FROM utilisateur WHERE idutilisateur = '".$id."'";
mysqli_query($con, $r);

require("../fonctions.php");
redirection("utilisateur_list.php");
?>