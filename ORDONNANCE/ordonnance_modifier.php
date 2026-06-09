<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Modifier Ordonnance</title>
<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "SELECT * FROM ordonnance WHERE idordonnance = '".$id."'";
$res = mysqli_query($con, $r);
$dataS = mysqli_fetch_assoc($res);
?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-file-medical me-2"></i>Ordonnances</h5>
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

    <div class="page-card col-md-8 mx-auto">
        <div class="page-card-header">
            <h4><i class="bi bi-pencil-square me-2"></i>Modifier ordonnance</h4>
            <a href="ordonnance_list.php" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
        <div class="page-card-body">
            <form method="post" action="ordonnance_update.php">

                <input type="hidden" name="id" value="<?php echo $dataS['idordonnance']; ?>">

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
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
                    <div class="col-md-4">
                        <label class="form-label">Médecin</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                            <input type="text" name="medecin" class="form-control" value="<?php echo $dataS['medecin']; ?>">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Date ordonnance</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                            <input type="date" name="date_ordonnance" class="form-control" value="<?php echo $dataS['date_ordonnance']; ?>" required>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <div class="card border-0" style="background:#e8f4fd; border-radius:12px;">
                            <div class="card-body">
                                <h6 style="color:#1a6fc4; font-weight:700;"><i class="bi bi-eye me-2"></i>Oeil Droit (OD)</h6>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label class="form-label">Sphère</label>
                                        <input type="number" step="0.25" name="od_sphere" class="form-control" value="<?php echo $dataS['od_sphere']; ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Cylindre</label>
                                        <input type="number" step="0.25" name="od_cylindre" class="form-control" value="<?php echo $dataS['od_cylindre']; ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Axe (°)</label>
                                        <input type="number" name="od_axe" class="form-control" value="<?php echo $dataS['od_axe']; ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Addition</label>
                                        <input type="number" step="0.25" name="od_addition" class="form-control" value="<?php echo $dataS['od_addition']; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card border-0" style="background:#e8fdf0; border-radius:12px;">
                            <div class="card-body">
                                <h6 style="color:#198754; font-weight:700;"><i class="bi bi-eye me-2"></i>Oeil Gauche (OG)</h6>
                                <div class="row g-2">
                                    <div class="col-6">
                                        <label class="form-label">Sphère</label>
                                        <input type="number" step="0.25" name="og_sphere" class="form-control" value="<?php echo $dataS['og_sphere']; ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Cylindre</label>
                                        <input type="number" step="0.25" name="og_cylindre" class="form-control" value="<?php echo $dataS['og_cylindre']; ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Axe (°)</label>
                                        <input type="number" name="og_axe" class="form-control" value="<?php echo $dataS['og_axe']; ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label">Addition</label>
                                        <input type="number" step="0.25" name="og_addition" class="form-control" value="<?php echo $dataS['og_addition']; ?>">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Remarques</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                        <input type="text" name="remarques" class="form-control" value="<?php echo $dataS['remarques']; ?>">
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="ordonnance_list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
                    <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Enregistrer</button>
                </div>

            </form>
        </div>
    </div>

</div>
</body>
</html>
<?php mysqli_close($con); ?>