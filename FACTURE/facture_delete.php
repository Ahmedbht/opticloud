<?php
$id = $_GET['id'];
require("../connexion.php");

mysqli_query($con, "DELETE FROM facture WHERE idfacture = '".$id."'");

require("../fonctions.php");
redirection("facture_list.php");
?>