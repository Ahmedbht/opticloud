-e <?php require("../auth/session_check.php"); ?>
<?php
extract($_POST);
require("../connexion.php");

// Only update password if a new one was entered
if (!empty($mot_de_passe)) {
    $mdp = "mot_de_passe = '".MD5($mot_de_passe)."',";
} else {
    $mdp = "";
}

$r = "UPDATE utilisateur SET
    nom    = '".$nom."',
    prenom = '".$prenom."',
    login  = '".$login."',
    ".$mdp."
    role   = '".$role."',
    actif  = '".$actif."'
    WHERE idutilisateur = '".$id."'";

mysqli_query($con, $r);

require("../fonctions.php");
redirection("utilisateur_list.php");
?>