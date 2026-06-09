<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Modifier Utilisateur</title>
<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "SELECT * FROM utilisateur WHERE idutilisateur = '".$id."'";
$res = mysqli_query($con, $r);
$dataS = mysqli_fetch_assoc($res);
?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-person-gear me-2"></i>Utilisateurs</h5>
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
            <h4><i class="bi bi-pencil-square me-2"></i>Modifier utilisateur</h4>
            <a href="utilisateur_list.php" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
        <div class="page-card-body">
            <form method="post" action="utilisateur_update.php">

                <input type="hidden" name="id" value="<?php echo $dataS['idutilisateur']; ?>">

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
                        <label class="form-label">Login</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-at"></i></span>
                            <input type="text" name="login" class="form-control" value="<?php echo $dataS['login']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nouveau mot de passe <small class="text-muted">(laisser vide pour ne pas changer)</small></label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" name="mot_de_passe" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Rôle</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-shield"></i></span>
                            <select name="role" class="form-select">
                                <option value="vendeur"  <?php if($dataS['role']=='vendeur')  echo 'selected'; ?>>Vendeur</option>
                                <option value="opticien" <?php if($dataS['role']=='opticien') echo 'selected'; ?>>Opticien</option>
                                <option value="admin"    <?php if($dataS['role']=='admin')    echo 'selected'; ?>>Admin</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Actif</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-toggle-on"></i></span>
                            <select name="actif" class="form-select">
                                <option value="1" <?php if($dataS['actif']==1) echo 'selected'; ?>>Oui</option>
                                <option value="0" <?php if($dataS['actif']==0) echo 'selected'; ?>>Non</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="utilisateur_list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
                    <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Enregistrer</button>
                </div>

            </form>
        </div>
    </div>

</div>
</body>
</html>
<?php mysqli_close($con); ?>