<?php require("../auth/session_check.php"); ?>
<?php
extract($_POST);
require("../connexion.php");

$date_creation = date("Y-m-d");

$r = "INSERT INTO client (nom, prenom, telephone, email, adresse, ville, date_naissance, sexe, date_creation)
      VALUES ('".$nom."', '".$prenom."', '".$telephone."', '".$email."', '".$adresse."', '".$ville."', '".$date_naissance."', '".$sexe."', '".$date_creation."')";

mysqli_query($con, $r);

require("../fonctions.php");
redirection("client_list.php");
?>