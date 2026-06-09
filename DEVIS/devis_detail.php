<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Détail Devis</title>
<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "SELECT d.*, c.nom, c.prenom
      FROM devis d
      LEFT JOIN client c ON d.idclient = c.idclient
      WHERE d.iddevis = '".$id."'";
$res = mysqli_query($con, $r);
$devis = mysqli_fetch_assoc($res);
$r2 = "SELECT * FROM detail_devis WHERE iddevis = '".$id."'";
$res2 = mysqli_query($con, $r2);
?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-file-text me-2"></i>Devis</h5>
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

    <div class="page-card">
        <div class="page-card-header">
            <h4><i class="bi bi-receipt me-2"></i>Détail devis #<?php echo $id; ?></h4>
            <div class="d-flex gap-2">
                <a href="devis_list.php" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i> Retour</a>
                <a href="devis_to_commande.php?id=<?php echo $id; ?>" class="btn btn-sm btn-success"><i class="bi bi-check-circle"></i> Convertir en commande</a>
            </div>
        </div>
        <div class="page-card-body">

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label">Client</label>
                    <input type="text" class="form-control" value="<?php echo $devis['nom'].' '.$devis['prenom']; ?>" disabled>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Date</label>
                    <input type="text" class="form-control" value="<?php echo $devis['date_devis']; ?>" disabled>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Statut</label>
                    <input type="text" class="form-control" value="<?php echo $devis['statut']; ?>" disabled>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Total</label>
                    <input type="text" class="form-control fw-bold" value="<?php echo number_format($devis['total'],2); ?> MAD" disabled>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Remarques</label>
                    <input type="text" class="form-control" value="<?php echo $devis['remarques']; ?>" disabled>
                </div>
            </div>

            <h5 class="mb-3"><i class="bi bi-list-ul me-2"></i>Produits</h5>
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Type</th>
                        <th>ID Produit</th>
                        <th>Quantité</th>
                        <th>Prix unitaire</th>
                        <th>Sous-total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $i=1; while ($det = mysqli_fetch_assoc($res2)) { ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><span class="badge bg-primary"><?php echo $det['type_produit']; ?></span></td>
                        <td><?php echo $det['idproduit']; ?></td>
                        <td class="text-center"><?php echo $det['quantite']; ?></td>
                        <td><?php echo number_format($det['prix_unitaire'],2); ?> MAD</td>
                        <td><strong><?php echo number_format($det['sous_total'],2); ?> MAD</strong></td>
                    </tr>
                    <?php } ?>
                </tbody>
                <tfoot>
                    <tr class="table-success">
                        <td colspan="5" class="text-end fw-bold">TOTAL :</td>
                        <td><strong><?php echo number_format($devis['total'],2); ?> MAD</strong></td>
                    </tr>
                </tfoot>
            </table>

        </div>
    </div>

</div>
</body>
</html>
<?php mysqli_close($con); ?>