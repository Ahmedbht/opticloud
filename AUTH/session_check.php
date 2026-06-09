<?php
session_start();
if (!isset($_SESSION['idutilisateur'])) {
    header("Location: ../login.php");
    exit;
}
?>