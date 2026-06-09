<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Ajouter Marque</title>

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
            <h4><i class="bi bi-plus-circle me-2"></i>Ajouter une marque</h4>
            <a href="marque_list.php" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
        <div class="page-card-body">
            <form method="post" action="marque_add.php">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">ID Marque</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-hash"></i></span>
                            <input type="text" name="idmarque" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nom</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                            <input type="text" name="nom" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Pays</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-globe"></i></span>
                            <input type="text" name="pays" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Description</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                            <input type="text" name="description" class="form-control">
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