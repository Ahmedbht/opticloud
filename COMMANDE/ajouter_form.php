<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Ajouter Commande</title>
<?php require("../connexion.php"); ?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-bag me-2"></i>Commandes</h5>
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
            <h4><i class="bi bi-plus-circle me-2"></i>Ajouter une commande</h4>
            <a href="commande_list.php" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
        <div class="page-card-body">
            <form method="post" action="commande_add.php">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Client</label>
                        <select name="idclient" class="form-select" required>
                            <option value="">-- Choisir un client --</option>
                            <?php
                            $res_client = mysqli_query($con, "SELECT idclient, nom, prenom FROM client ORDER BY nom");
                            while ($c = mysqli_fetch_assoc($res_client)) {
                                echo '<option value="'.$c['idclient'].'">'.$c['nom'].' '.$c['prenom'].'</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Devis</label>
                        <select name="iddevis" class="form-select" required>
                            <option value="">-- Choisir un devis --</option>
                            <?php
                            $res_devis = mysqli_query($con, "SELECT d.iddevis, c.nom, c.prenom, d.total FROM devis d LEFT JOIN client c ON d.idclient = c.idclient WHERE d.statut = 'validé' ORDER BY d.iddevis DESC");
                            while ($dv = mysqli_fetch_assoc($res_devis)) {
                                echo '<option value="'.$dv['iddevis'].'">#'.$dv['iddevis'].' - '.$dv['nom'].' '.$dv['prenom'].' ('.number_format($dv['total'],2).' MAD)</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Date commande</label>
                        <input type="date" name="date_commande" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Total (MAD)</label>
                        <input type="number" step="0.01" name="total" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Statut</label>
                        <select name="statut" class="form-select">
                            <option value="en attente">En attente</option>
                            <option value="en cours">En cours</option>
                            <option value="livrée">Livrée</option>
                            <option value="annulée">Annulée</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Remarques</label>
                        <input type="text" name="remarques" class="form-control">
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="commande_list.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Retour</a>
                    <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Enregistrer</button>
                </div>

            </form>
        </div>
    </div>

</div>
</body>
</html>