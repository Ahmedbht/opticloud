<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Modifier Client</title>
<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "SELECT * FROM client WHERE idclient = '".$id."'";
$res = mysqli_query($con, $r);
$dataS = mysqli_fetch_assoc($res);
?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-people me-2"></i>Clients</h5>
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

    <div class="page-card col-md-7 mx-auto">
        <div class="page-card-header">
            <h4><i class="bi bi-pencil-square me-2"></i>Modifier client</h4>
            <a href="client_list.php" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
        <div class="page-card-body">
            <form method="post" action="client_update.php">

                <input type="hidden" name="id" value="<?php echo $dataS['idclient']; ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nom</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="nom" class="form-control" value="<?php echo $dataS['nom']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Prénom</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" name="prenom" class="form-control" value="<?php echo $dataS['prenom']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Téléphone</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                            <input type="text" name="telephone" class="form-control" value="<?php echo $dataS['telephone']; ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" class="form-control" value="<?php echo $dataS['email']; ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Adresse</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                            <input type="text" name="adresse" class="form-control" value="<?php echo $dataS['adresse']; ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Ville</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-building"></i></span>
                            <input type="text" name="ville" class="form-control" value="<?php echo $dataS['ville']; ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date de naissance</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                            <input type="date" name="date_naissance" class="form-control" value="<?php echo $dataS['date_naissance']; ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Sexe</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-people"></i></span>
                            <select name="sexe" class="form-select">
                                <option value="homme" <?php if($dataS['sexe']=='homme') echo 'selected'; ?>>Homme</option>
                                <option value="femme" <?php if($dataS['sexe']=='femme') echo 'selected'; ?>>Femme</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="client_list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
                    <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Enregistrer</button>
                </div>

            </form>
        </div>
    </div>

</div>
</body>
</html>
<?php mysqli_close($con); ?>