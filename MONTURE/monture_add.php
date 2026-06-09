<?php require("../auth/session_check.php"); ?>
<?php
extract($_POST);
require("../connexion.php");

$r = "INSERT INTO monture (reference, modele, couleur, materiau, genre, prix, stock, idmarque, idfournisseur, idcategorie, description)
      VALUES ('".$reference."', '".$modele."', '".$couleur."', '".$materiau."', '".$genre."', '".$prix."', '".$stock."', '".$idmarque."', '".$idfournisseur."', '".$idcategorie."', '".$description."')";

mysqli_query($con, $r);

require("../fonctions.php");
redirection("monture_list.php");
?>