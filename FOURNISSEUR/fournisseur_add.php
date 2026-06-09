<?php require("../auth/session_check.php"); ?>
<?php
extract($_POST);
require("../connexion.php");
$r = "insert into fournisseur values('".$idfournisseur."','". $nom."','". $responsable."','". $adresse."','". $ville."','". $telephone."','". $email."')";
mysqli_query($con,$r);
require("../fonctions.php");
redirection("fournisseur_list.php");

?>