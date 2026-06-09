<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Confirmation Suppression</title>
<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "SELECT * FROM fournisseur WHERE idfournisseur = '".$id."'";
$res = mysqli_query($con, $r);
$dataS = mysqli_fetch_assoc($res);
?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-truck me-2"></i>Fournisseurs</h5>
        <div class="user-info">
            <div class="avatar"><?php echo strtoupper(substr($_SESSION['prenom'], 0, 1)); ?></div>
            <div>
                <div style="font-weight:600; font-size:0.9rem"><?php echo $_SESSION['prenom'].' '.$_SESSION['nom']; ?></div>
                <div style="font-size:0.75rem; color:#888"><?php echo $_SESSION['role']; ?></div>
            </div>
            <a href="../logout.php" class="btn btn-sm btn-outline-danger ms-2">
                <i class="bi bi-box-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="page-card col-md-6 mx-auto">
        <div class="page-card-header" style="background: linear-gradient(135deg, #a71d2a, #dc3545);">
            <h4><i class="bi bi-exclamation-triangle-fill me-2"></i>Confirmation de suppression</h4>
            <a href="fournisseur_list.php" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
        <div class="page-card-body">

            <div class="alert alert-warning">
                <i class="bi bi-info-circle"></i> Vous êtes sur le point de supprimer ce fournisseur.
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">ID</label>
                    <input type="text" class="form-control" value="<?php echo $dataS['idfournisseur']; ?>" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nom</label>
                    <input type="text" class="form-control" value="<?php echo $dataS['nom']; ?>" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Responsable</label>
                    <input type="text" class="form-control" value="<?php echo $dataS['responsable']; ?>" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Ville</label>
                    <input type="text" class="form-control" value="<?php echo $dataS['ville']; ?>" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Téléphone</label>
                    <input type="text" class="form-control" value="<?php echo $dataS['telephone']; ?>" disabled>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="text" class="form-control" value="<?php echo $dataS['email']; ?>" disabled>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="fournisseur_delete.php?id=<?php echo $id; ?>" class="btn btn-danger"><i class="bi bi-trash"></i> Oui, Supprimer</a>
                <a href="fournisseur_list.php" class="btn btn-secondary"><i class="bi bi-x-circle"></i> Annuler</a>
            </div>

        </div>
    </div>

</div>
</body>
</html>
<?php mysqli_close($con); ?>