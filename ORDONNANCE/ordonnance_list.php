<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Liste des ordonnances</title>
<?php
require("../connexion.php");
$r = "SELECT o.*, c.nom, c.prenom
      FROM ordonnance o
      LEFT JOIN client c ON o.idclient = c.idclient
      ORDER BY o.date_ordonnance DESC";
$res = mysqli_query($con, $r);
$nombre = mysqli_num_rows($res);
?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-file-medical me-2"></i>Ordonnances</h5>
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
            <h4><i class="bi bi-file-medical me-2"></i>Liste des ordonnances
                <span class="badge bg-white text-primary ms-2"><?php echo $nombre; ?></span>
            </h4>
            <div class="d-flex gap-2">
                <a href="ajouter_form.php" class="btn btn-sm btn-light">
                    <i class="bi bi-plus-circle"></i> Ajouter
                </a>
                <a href="ordonnance_print.php" class="btn btn-sm btn-warning">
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
                            <th>Médecin</th>
                            <th>Date</th>
                            <th colspan="4" class="text-center" style="background:#e8f4fd; color:#1a6fc4">Oeil Droit (OD)</th>
                            <th colspan="4" class="text-center" style="background:#e8fdf0; color:#198754">Oeil Gauche (OG)</th>
                            <th>Remarques</th>
                            <th>Actions</th>
                        </tr>
                        <tr class="small">
                            <th></th><th></th><th></th><th></th>
                            <th style="background:#e8f4fd">Sph.</th>
                            <th style="background:#e8f4fd">Cyl.</th>
                            <th style="background:#e8f4fd">Axe</th>
                            <th style="background:#e8f4fd">Add.</th>
                            <th style="background:#e8fdf0">Sph.</th>
                            <th style="background:#e8fdf0">Cyl.</th>
                            <th style="background:#e8fdf0">Axe</th>
                            <th style="background:#e8fdf0">Add.</th>
                            <th></th><th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($d = mysqli_fetch_assoc($res)) { ?>
                        <tr>
                            <td><span class="badge bg-primary"><?php echo $d['idordonnance']; ?></span></td>
                            <td><strong><?php echo $d['nom'].' '.$d['prenom']; ?></strong></td>
                            <td><?php echo $d['medecin']; ?></td>
                            <td><?php echo $d['date_ordonnance']; ?></td>
                            <td class="text-center"><?php echo $d['od_sphere']; ?></td>
                            <td class="text-center"><?php echo $d['od_cylindre']; ?></td>
                            <td class="text-center"><?php echo $d['od_axe']; ?></td>
                            <td class="text-center"><?php echo $d['od_addition']; ?></td>
                            <td class="text-center"><?php echo $d['og_sphere']; ?></td>
                            <td class="text-center"><?php echo $d['og_cylindre']; ?></td>
                            <td class="text-center"><?php echo $d['og_axe']; ?></td>
                            <td class="text-center"><?php echo $d['og_addition']; ?></td>
                            <td style="font-size:0.82rem; color:#888"><?php echo $d['remarques']; ?></td>
                            <td>
                                <a href="ordonnance_modifier.php?id=<?php echo $d['idordonnance']; ?>" class="btn btn-sm btn-success"><i class="bi bi-pencil-square"></i></a>
                                <a href="ordonnance_confirm.php?id=<?php echo $d['idordonnance']; ?>" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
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