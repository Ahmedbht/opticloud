<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Modifier Facture</title>
<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "SELECT * FROM facture WHERE idfacture = '".$id."'";
$res = mysqli_query($con, $r);
$dataS = mysqli_fetch_assoc($res);
?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-receipt me-2"></i>Factures</h5>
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
            <h4><i class="bi bi-pencil-square me-2"></i>Modifier facture #<?php echo $id; ?></h4>
            <a href="facture_list.php" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
        <div class="page-card-body">
            <form method="post" action="facture_update.php">

                <input type="hidden" name="id" value="<?php echo $dataS['idfacture']; ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">ID Facture</label>
                        <input type="text" class="form-control" value="<?php echo $dataS['idfacture']; ?>" readonly>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date facture</label>
                        <input type="date" name="date_facture" class="form-control" value="<?php echo $dataS['date_facture']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Montant total (MAD)</label>
                        <input type="number" step="0.01" name="montant_total" class="form-control" value="<?php echo $dataS['montant_total']; ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Statut</label>
                        <select name="statut" class="form-select">
                            <option value="générée"  <?php if($dataS['statut']=='générée')  echo 'selected'; ?>>Générée</option>
                            <option value="envoyée"  <?php if($dataS['statut']=='envoyée')  echo 'selected'; ?>>Envoyée</option>
                            <option value="archivée" <?php if($dataS['statut']=='archivée') echo 'selected'; ?>>Archivée</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="facture_list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
                    <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Enregistrer</button>
                </div>

            </form>
        </div>
    </div>

</div>
</body>
</html>
<?php mysqli_close($con); ?>