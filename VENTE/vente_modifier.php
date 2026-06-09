<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Modifier Vente</title>
<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "SELECT v.*, c.nom, c.prenom FROM vente v LEFT JOIN client c ON v.idclient = c.idclient WHERE v.idvente = '".$id."'";
$res = mysqli_query($con, $r);
$dataS = mysqli_fetch_assoc($res);
?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-cart me-2"></i>Ventes</h5>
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
            <h4><i class="bi bi-pencil-square me-2"></i>Modifier vente #<?php echo $id; ?></h4>
            <a href="vente_list.php" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
        <div class="page-card-body">
            <form method="post" action="vente_update.php">

                <input type="hidden" name="id" value="<?php echo $dataS['idvente']; ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Client</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <select name="idclient" class="form-select" required>
                                <?php
                                $res_client = mysqli_query($con, "SELECT idclient, nom, prenom FROM client ORDER BY nom");
                                while ($c = mysqli_fetch_assoc($res_client)) {
                                    $sel = ($dataS['idclient'] == $c['idclient']) ? 'selected' : '';
                                    echo '<option value="'.$c['idclient'].'" '.$sel.'>'.$c['nom'].' '.$c['prenom'].'</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date vente</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                            <input type="date" name="date_vente" class="form-control" value="<?php echo $dataS['date_vente']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Statut</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-flag"></i></span>
                            <select name="statut" class="form-select">
                                <option value="en cours" <?php if($dataS['statut']=='en cours') echo 'selected'; ?>>En cours</option>
                                <option value="payée"    <?php if($dataS['statut']=='payée')    echo 'selected'; ?>>Payée</option>
                                <option value="annulée"  <?php if($dataS['statut']=='annulée')  echo 'selected'; ?>>Annulée</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Remarques</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                            <input type="text" name="remarques" class="form-control" value="<?php echo $dataS['remarques']; ?>">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="vente_list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
                    <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Enregistrer</button>
                </div>

            </form>
        </div>
    </div>

</div>
</body>
</html>
<?php mysqli_close($con); ?>