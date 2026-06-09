<?php
extract($_POST);
require("../connexion.php");
echo$r = "update opticien set
ID Opticien ='".$idopticien."',
Nom Magasine ='". $nommagasine."',
Respnsable ='". $responsable."',
Telephone='". $telephone."',
Email='". $email."',
Adresse='". $adresse."',
Ville='". $ville."',
Pays='". $pais."',
Date inscription='". $dateinscription."',
Staut='". $statiut."',
Licence='". $licence."'
where idverre = ".$id.;


mysqli_query($con,$r);
require("../fonctions.php");
redirection("opticien_list.php");


?>