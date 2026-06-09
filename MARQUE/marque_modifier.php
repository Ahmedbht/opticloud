<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Modifier Marque</title>
<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "SELECT * FROM marque WHERE idmarque = '".$id."'";
$res = mysqli_query($con, $r);
$dataS = mysqli_fetch_assoc($res);
?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-award me-2"></i>Marques</h5>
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
        <div class="page-card-header">
            <h4><i class="bi bi-pencil-square me-2"></i>Modifier marque</h4>
            <a href="marque_list.php" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
        <div class="page-card-body">
            <form method="post" action="marque_update.php">

                <input type="hidden" name="id" value="<?php echo $dataS['idmarque']; ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">ID Marque</label>
                        <input type="text" class="form-control" value="<?php echo $dataS['idmarque']; ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nom</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                            <input type="text" name="nom" class="form-control" value="<?php echo $dataS['nom']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pays</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-globe"></i></span>
                            <input type="text" name="pays" class="form-control" value="<?php echo $dataS['pays']; ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Description</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                            <input type="text" name="description" class="form-control" value="<?php echo $dataS['description']; ?>">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="marque_list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
                    <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Enregistrer</button>
                </div>

            </form>
        </div>
    </div>

</div>
</body>
</html>
<?php mysqli_close($con); ?>