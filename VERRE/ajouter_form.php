<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Ajouter Verre</title>
<?php require("../connexion.php"); ?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-circle me-2"></i>Verres</h5>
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
            <h4><i class="bi bi-plus-circle me-2"></i>Ajouter un verre</h4>
            <a href="verre_list.php" class="btn btn-sm btn-light">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>
        <div class="page-card-body">
            <form method="post" action="verre_add.php">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">ID verre</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-hash"></i></span>
                            <input type="text" name="idverre" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nom verre</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                            <input type="text" name="nom" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Type</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-list-ul"></i></span>
                            <input type="text" name="type" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Indice</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                            <input type="number" step="0.01" name="indice" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Traitement</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
                            <input type="text" name="traitement" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Prix (MAD)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-currency-exchange"></i></span>
                            <input type="number" step="0.01" name="prix" class="form-control" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Marque</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-building"></i></span>
                            <select name="idmarque" class="form-select" required>
                                <option value="">-- Choisir une marque --</option>
                                <?php
                                $res_marque = mysqli_query($con, "SELECT idmarque, nom FROM marque ORDER BY nom");
                                while ($m = mysqli_fetch_assoc($res_marque)) {
                                    echo '<option value="'.$m['idmarque'].'">'.$m['idmarque'].' - '.$m['nom'].'</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Fournisseur</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-truck"></i></span>
                            <select name="idfournisseur" class="form-select" required>
                                <option value="">-- Choisir un fournisseur --</option>
                                <?php
                                $res_fourn = mysqli_query($con, "SELECT idfournisseur, nom FROM fournisseur ORDER BY nom");
                                while ($f = mysqli_fetch_assoc($res_fourn)) {
                                    echo '<option value="'.$f['idfournisseur'].'">'.$f['idfournisseur'].' - '.$f['nom'].'</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                            <input type="text" name="description" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="verre_list.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Enregistrer
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
</body>
</html>