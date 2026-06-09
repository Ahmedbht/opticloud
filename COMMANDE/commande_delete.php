<?php
$id = $_GET['id'];
require("../connexion.php");

mysqli_query($con, "DELETE FROM paiement WHERE idcommande = '".$id."'");
mysqli_query($con, "DELETE FROM commande WHERE idcommande = '".$id."'");

require("../fonctions.php");
redirection("commande_list.php");
?>