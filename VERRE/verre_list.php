<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<?php
require("../connexion.php");
$r = "SELECT v.*, m.nom AS nom_marque, f.nom AS nom_fournisseur 
      FROM verre v
      LEFT JOIN marque m ON v.idmarque = m.idmarque
      LEFT JOIN fournisseur f ON v.idfournisseur = f.idfournisseur";
$res = mysqli_query($con, $r);
$nombre = mysqli_num_rows($res);
?>
<title>Liste des verres</title>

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

    <div class="page-card">
        <div class="page-card-header">
            <h4><i class="bi bi-circle me-2"></i>Liste des verres
                <span class="badge bg-white text-primary ms-2"><?php echo $nombre; ?></span>
            </h4>
            <div class="d-flex gap-2">
                <a href="ajouter_form.php" class="btn btn-sm btn-light">
                    <i class="bi bi-plus-circle"></i> Ajouter
                </a>
                <a href="verre_print.php" class="btn btn-sm btn-warning">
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
                            <th>Nom</th>
                            <th>Type</th>
                            <th>Indice</th>
                            <th>Traitement</th>
                            <th>Prix</th>
                            <th>Marque</th>
                            <th>Fournisseur</th>
                            <th>Description</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($d = mysqli_fetch_assoc($res)) { ?>
                        <tr>
                            <td><span class="badge bg-primary"><?php echo $d['idverre']; ?></span></td>
                            <td><strong><?php echo $d['nom']; ?></strong></td>
                            <td><?php echo $d['type']; ?></td>
                            <td class="text-center"><?php echo $d['indice']; ?></td>
                            <td><?php echo $d['traitement']; ?></td>
                            <td><strong><?php echo number_format($d['prix'],2); ?> MAD</strong></td>
                            <td><?php echo $d['nom_marque']; ?></td>
                            <td><?php echo $d['nom_fournisseur']; ?></td>
                            <td style="max-width:150px; font-size:0.8rem; color:#888"><?php echo $d['description']; ?></td>
                            <td>
                                <a href="verre_modifier.php?id=<?php echo $d['idverre']; ?>" class="btn btn-sm btn-success"><i class="bi bi-pencil-square"></i></a>
                                <a href="verre_confirm.php?id=<?php echo $d['idverre']; ?>" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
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