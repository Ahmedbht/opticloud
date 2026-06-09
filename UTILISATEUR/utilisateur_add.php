-e <?php require("../auth/session_check.php"); ?>
<?php
extract($_POST);
require("../connexion.php");

$mdp_hashed = MD5($mot_de_passe);

$r = "INSERT INTO utilisateur (nom, prenom, login, mot_de_passe, role, actif)
      VALUES ('".$nom."', '".$prenom."', '".$login."', '".$mdp_hashed."', '".$role."', '".$actif."')";

mysqli_query($con, $r);

require("../fonctions.php");
redirection("utilisateur_list.php");
?>