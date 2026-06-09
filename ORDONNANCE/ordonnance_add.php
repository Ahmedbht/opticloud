<?php require("../auth/session_check.php"); ?>
<?php
extract($_POST);
require("../connexion.php");

$r = "INSERT INTO ordonnance (idclient, medecin, date_ordonnance, od_sphere, od_cylindre, od_axe, od_addition, og_sphere, og_cylindre, og_axe, og_addition, remarques)
      VALUES ('".$idclient."', '".$medecin."', '".$date_ordonnance."',
              ".($od_sphere   != '' ? "'".$od_sphere."'"   : "NULL").",
              ".($od_cylindre != '' ? "'".$od_cylindre."'" : "NULL").",
              ".($od_axe      != '' ? "'".$od_axe."'"      : "NULL").",
              ".($od_addition != '' ? "'".$od_addition."'" : "NULL").",
              ".($og_sphere   != '' ? "'".$og_sphere."'"   : "NULL").",
              ".($og_cylindre != '' ? "'".$og_cylindre."'" : "NULL").",
              ".($og_axe      != '' ? "'".$og_axe."'"      : "NULL").",
              ".($og_addition != '' ? "'".$og_addition."'" : "NULL").",
              '".$remarques."')";

mysqli_query($con, $r);

require("../fonctions.php");
redirection("ordonnance_list.php");
?>