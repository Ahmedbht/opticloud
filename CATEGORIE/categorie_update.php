<?php require("../auth/session_check.php"); ?>
<?php
extract($_POST);
require("../connexion.php");

$r = "UPDATE categorie SET
    nomcategorie = '".$nomcategorie."'
    WHERE idcategorie = '".$id."'";

mysqli_query($con, $r);

require("../fonctions.php");
redirection("categorie_list.php");
?>