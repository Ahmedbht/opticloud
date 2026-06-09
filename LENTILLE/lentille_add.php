<?php require("../auth/session_check.php"); ?>
<?php
extract($_POST);
require("../connexion.php");

$r = "INSERT INTO lentille (idlentille, nom, marque, type, materiau, correction, couleur, diametre, rayon_courbure, puissance_min, puissance_max, prix, stock, idfournisseur, description)
      VALUES ('".$idlentille."', '".$nom."', '".$marque."', '".$type."', '".$materiau."', '".$correction."', '".$couleur."', '".$diametre."', '".$rayon_courbure."', '".$puissance_min."', '".$puissance_max."', '".$prix."', '".$stock."', '".$idfournisseur."', '".$description."')";

mysqli_query($con, $r);

require("../fonctions.php");
redirection("lentille_list.php");
?>