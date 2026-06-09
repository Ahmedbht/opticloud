<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Liste des factures</title>
<?php
require("../connexion.php");
$r = "SELECT f.*, c.nom, c.prenom
      FROM facture f
      LEFT JOIN client c ON f.idclient = c.idclient
      ORDER BY f.date_facture DESC";
$res = mysqli_query($con, $r);
$nombre = mysqli_num_rows($res);
?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-receipt me-2"></i>Factures</h5>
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
            <h4><i class="bi bi-receipt me-2"></i>Liste des factures
                <span class="badge bg-white text-primary ms-2"><?php echo $nombre; ?></span>
            </h4>
            <a href="facture_print_all.php" class="btn btn-sm btn-warning">
                <i class="bi bi-printer"></i> Imprimer tout
            </a>
        </div>
        <div class="page-card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>ID Commande</th>
                            <th>Date</th>
                            <th>Montant total</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($d = mysqli_fetch_assoc($res)) { ?>
                        <tr>
                            <td><span class="badge bg-primary"><?php echo $d['idfacture']; ?></span></td>
                            <td><strong><?php echo $d['nom'].' '.$d['prenom']; ?></strong></td>
                            <td><span class="badge bg-secondary">#<?php echo $d['idcommande']; ?></span></td>
                            <td><?php echo $d['date_facture']; ?></td>
                            <td><strong><?php echo number_format($d['montant_total'],2); ?> MAD</strong></td>
                            <td>
                                <?php
                                $s = $d['statut'];
                                $b = $s=='générée' ? 'bg-info text-dark' : ($s=='envoyée' ? 'bg-success' : 'bg-secondary');
                                echo '<span class="badge '.$b.'">'.$s.'</span>';
                                ?>
                            </td>
                            <td>
                                <a href="facture_print.php?id=<?php echo $d['idfacture']; ?>" class="btn btn-sm btn-warning text-white" title="Imprimer"><i class="bi bi-printer"></i></a>
                                <a href="facture_modifier.php?id=<?php echo $d['idfacture']; ?>" class="btn btn-sm btn-success" title="Modifier"><i class="bi bi-pencil-square"></i></a>
                                <a href="facture_confirm.php?id=<?php echo $d['idfacture']; ?>" class="btn btn-sm btn-danger" title="Supprimer"><i class="bi bi-trash"></i></a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
</body>
</html>
<?php mysqli_close($con); ?>