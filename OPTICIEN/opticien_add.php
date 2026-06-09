<?php
extract($_POST);
require("../connexion.php");
$r = "insert into verre values('".$idverre."','". $nom."','". $type."','". $indice."','". $traitement."','". $prix."','". $idmarque."','". $description."')";
mysqli_query($con,$r);
require("../fonctions.php");
redirection("opticien_list.php");

?>