<?php
$id = $_GET['id'];
require("../connexion.php");

$r = "SELECT * FROM devis WHERE iddevis = '".$id."'";
$res = mysqli_query($con, $r);
$devis = mysqli_fetch_assoc($res);

$r2 = "INSERT INTO commande (iddevis, idclient, date_commande, total, statut)
       VALUES ('".$id."', '".$devis['idclient']."', '".date('Y-m-d')."', '".$devis['total']."', 'en attente')";
mysqli_query($con, $r2);

$r3 = "UPDATE devis SET statut = 'validé' WHERE iddevis = '".$id."'";
mysqli_query($con, $r3);

require("../fonctions.php");
redirection("../commande/commande_list.php");
?>