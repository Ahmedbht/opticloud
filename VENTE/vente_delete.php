<?php require("../auth/session_check.php"); ?>
<?php
$id = $_GET['id'];
require("../connexion.php");

// Delete details first (FK constraint)
mysqli_query($con, "DELETE FROM detail_vente WHERE idvente = '".$id."'");

// Then delete vente
mysqli_query($con, "DELETE FROM vente WHERE idvente = '".$id."'");

require("../fonctions.php");
redirection("vente_list.php");
?>