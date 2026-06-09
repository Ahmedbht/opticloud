<?php
$id = $_GET['id'];
require("../connexion.php");

mysqli_query($con, "DELETE FROM detail_devis WHERE iddevis = '".$id."'");
mysqli_query($con, "DELETE FROM devis WHERE iddevis = '".$id."'");

require("../fonctions.php");
redirection("devis_list.php");
?>