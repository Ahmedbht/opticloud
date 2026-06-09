<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Liste des devis</title>
<?php
require("../connexion.php");
$r = "SELECT d.*, c.nom, c.prenom
      FROM devis d
      LEFT JOIN client c ON d.idclient = c.idclient
      ORDER BY d.date_devis DESC";
$res = mysqli_query($con, $r);
$nombre = mysqli_num_rows($res);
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
            <h4><i class="bi bi-file-text me-2"></i>Liste des devis
                <span class="badge bg-white text-primary ms-2"><?php echo $nombre; ?></span>
            </h4>
            <div class="d-flex gap-2">
                <a href="ajouter_form.php" class="btn btn-sm btn-light">
                    <i class="bi bi-plus-circle"></i> Ajouter
                </a>
                <a href="devis_print.php" class="btn btn-sm btn-warning">
                    <i class="bi bi-printer"></i> Imprimer
                </a>
            </div>
        </div>
        <div class="page-card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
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
                            <td><span class="badge bg-primary"><?php echo $d['iddevis']; ?></span></td>
                            <td><strong><?php echo $d['nom'].' '.$d['prenom']; ?></strong></td>
                            <td><?php echo $d['date_devis']; ?></td>
                            <td><strong><?php echo number_format($d['total'],2); ?> MAD</strong></td>
                            <td>
                                <?php
                                $s = $d['statut'];
                                $b = $s=='validé' ? 'bg-success' : ($s=='en attente' ? 'bg-warning text-dark' : 'bg-danger');
                                echo '<span class="badge '.$b.'">'.$s.'</span>';
                                ?>
                            </td>
                            <td style="color:#888; font-size:0.82rem"><?php echo $d['remarques']; ?></td>
                            <td>
                                <a href="devis_detail.php?id=<?php echo $d['iddevis']; ?>" class="btn btn-sm btn-info text-white" title="Détails"><i class="bi bi-eye"></i></a>
                                <a href="devis_modifier.php?id=<?php echo $d['iddevis']; ?>" class="btn btn-sm btn-success" title="Modifier"><i class="bi bi-pencil-square"></i></a>
                                <a href="devis_confirm.php?id=<?php echo $d['iddevis']; ?>" class="btn btn-sm btn-danger" title="Supprimer"><i class="bi bi-trash"></i></a>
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