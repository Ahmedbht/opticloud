<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Ajouter Lentille</title>
<?php require("../connexion.php"); ?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-eye me-2"></i>Lentilles</h5>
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
            <h4><i class="bi bi-plus-circle me-2"></i>Ajouter une lentille</h4>
            <a href="lentille_list.php" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
        <div class="page-card-body">
            <form method="post" action="lentille_add.php">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">ID lentille</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-hash"></i></span>
                            <input type="text" name="idlentille" class="form-control" required>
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
                        <label class="form-label">Marque</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-building"></i></span>
                            <select name="marque" class="form-select" required>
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
                        <label class="form-label">Type</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-list-ul"></i></span>
                            <select name="type" class="form-select" required>
                                <option value="">-- Choisir --</option>
                                <option value="journalière">Journalière</option>
                                <option value="hebdomadaire">Hebdomadaire</option>
                                <option value="mensuelle">Mensuelle</option>
                                <option value="annuelle">Annuelle</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Matériau</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-layers"></i></span>
                            <input type="text" name="materiau" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Correction</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-eye"></i></span>
                            <select name="correction" class="form-select" required>
                                <option value="">-- Choisir --</option>
                                <option value="sphérique">Sphérique</option>
                                <option value="torique">Torique</option>
                                <option value="multifocale">Multifocale</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Couleur</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-palette"></i></span>
                            <input type="text" name="couleur" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Diamètre (mm)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-circle"></i></span>
                            <input type="number" step="0.1" name="diametre" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Rayon de courbure (mm)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-bezier"></i></span>
                            <input type="number" step="0.01" name="rayon_courbure" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Puissance min</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-dash-circle"></i></span>
                            <input type="number" step="0.01" name="puissance_min" class="form-control">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Puissance max</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-plus-circle"></i></span>
                            <input type="number" step="0.01" name="puissance_max" class="form-control">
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
                        <label class="form-label">Stock</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-box-seam"></i></span>
                            <input type="number" name="stock" class="form-control" value="0" required>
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
                    <a href="lentille_list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
                    <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Enregistrer</button>
                </div>

            </form>
        </div>
    </div>

</div>
</body>
</html>