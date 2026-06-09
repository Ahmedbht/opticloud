<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Détail Vente</title>
<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "SELECT v.*, c.nom, c.prenom FROM vente v LEFT JOIN client c ON v.idclient = c.idclient WHERE v.idvente = '".$id."'";
$res = mysqli_query($con, $r);
$vente = mysqli_fetch_assoc($res);
$r2 = "SELECT * FROM detail_vente WHERE idvente = '".$id."'";
$res2 = mysqli_query($con, $r2);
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

    <div class="page-card">
        <div class="page-card-header">
            <h4><i class="bi bi-receipt me-2"></i>Détail vente #<?php echo $id; ?></h4>
            <a href="vente_list.php" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i> Retour</a>
        </div>
        <div class="page-card-body">

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <label class="form-label">Client</label>
                    <input type="text" class="form-control" value="<?php echo $vente['nom'].' '.$vente['prenom']; ?>" disabled>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Date</label>
                    <input type="text" class="form-control" value="<?php echo $vente['date_vente']; ?>" disabled>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Statut</label>
                    <input type="text" class="form-control" value="<?php echo $vente['statut']; ?>" disabled>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Total</label>
                    <input type="text" class="form-control fw-bold" value="<?php echo number_format($vente['total'],2); ?> MAD" disabled>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Remarques</label>
                    <input type="text" class="form-control" value="<?php echo $vente['remarques']; ?>" disabled>
                </div>
            </div>

            <h5 class="mb-3"><i class="bi bi-list-ul me-2"></i>Produits achetés</h5>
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
                        <td><strong><?php echo number_format($vente['total'],2); ?> MAD</strong></td>
                    </tr>
                </tfoot>
            </table>

        </div>
    </div>

</div>
</body>
</html>
<?php mysqli_close($con); ?>