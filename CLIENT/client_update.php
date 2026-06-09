<?php require("../auth/session_check.php"); ?>
<?php
extract($_POST);
require("../connexion.php");

$r = "UPDATE client SET
    nom            = '".$nom."',
    prenom         = '".$prenom."',
    telephone      = '".$telephone."',
    email          = '".$email."',
    adresse        = '".$adresse."',
    ville          = '".$ville."',
    date_naissance = '".$date_naissance."',
    sexe           = '".$sexe."'
    WHERE idclient = '".$id."'";

mysqli_query($con, $r);

require("../fonctions.php");
redirection("client_list.php");
?>