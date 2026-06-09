<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Liste des commandes</title>
<?php
require("../connexion.php");
$r = "SELECT co.*, c.nom, c.prenom
      FROM commande co
      LEFT JOIN client c ON co.idclient = c.idclient
      ORDER BY co.date_commande DESC";
$res = mysqli_query($con, $r);
$nombre = mysqli_num_rows($res);
?>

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

    <div class="page-card">
        <div class="page-card-header">
            <h4><i class="bi bi-bag me-2"></i>Liste des commandes
                <span class="badge bg-white text-primary ms-2"><?php echo $nombre; ?></span>
            </h4>
            <a href="ajouter_form.php" class="btn btn-sm btn-light">
                <i class="bi bi-plus-circle"></i> Ajouter
            </a>
        </div>
        <div class="page-card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>ID Devis</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Statut</th>
                            <th>Remarques</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($d = mysqli_fetch_assoc($res)) { ?>
                        <tr>
                            <td><span class="badge bg-primary"><?php echo $d['idcommande']; ?></span></td>
                            <td><strong><?php echo $d['nom'].' '.$d['prenom']; ?></strong></td>
                            <td><span class="badge bg-secondary">#<?php echo $d['iddevis']; ?></span></td>
                            <td><?php echo $d['date_commande']; ?></td>
                            <td><strong><?php echo number_format($d['total'],2); ?> MAD</strong></td>
                            <td>
                                <?php
                                $s = $d['statut'];
                                $b = $s=='livrée' ? 'bg-success' : ($s=='en cours' ? 'bg-info text-dark' : ($s=='annulée' ? 'bg-danger' : 'bg-warning text-dark'));
                                echo '<span class="badge '.$b.'">'.$s.'</span>';
                                ?>
                            </td>
                            <td style="color:#888; font-size:0.82rem"><?php echo $d['remarques']; ?></td>
                            <td>
                                <a href="commande_paiement.php?id=<?php echo $d['idcommande']; ?>" class="btn btn-sm btn-success" title="Paiement"><i class="bi bi-cash-coin"></i></a>
                                <a href="commande_modifier.php?id=<?php echo $d['idcommande']; ?>" class="btn btn-sm btn-warning text-white" title="Modifier"><i class="bi bi-pencil-square"></i></a>
                                <a href="commande_confirm.php?id=<?php echo $d['idcommande']; ?>" class="btn btn-sm btn-danger" title="Supprimer"><i class="bi bi-trash"></i></a>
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