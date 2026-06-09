<?php require("../auth/session_check.php"); ?>
<?php
extract($_POST);
require("../connexion.php");
echo$r = "update marque set
idmarque ='".$idmarque."',
nom='". $nom."',
pays='". $pays."',
description='". $description."'
where idmarque = '".$id."'";


mysqli_query($con,$r);
require("../fonctions.php");
redirection("marque_list.php");


?>