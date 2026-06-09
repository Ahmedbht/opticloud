<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Liste des catégories</title>
<?php
require("../connexion.php");
$r = "SELECT * FROM categorie ORDER BY idcategorie";
$res = mysqli_query($con, $r);
$nombre = mysqli_num_rows($res);
?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-grid-3x3 me-2"></i>Catégories</h5>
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
            <h4><i class="bi bi-grid-3x3 me-2"></i>Liste des catégories
                <span class="badge bg-white text-primary ms-2"><?php echo $nombre; ?></span>
            </h4>
            <div class="d-flex gap-2">
                <a href="ajouter_form.php" class="btn btn-sm btn-light">
                    <i class="bi bi-plus-circle"></i> Ajouter
                </a>
                <a href="categorie_print.php" class="btn btn-sm btn-warning">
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
                            <th>Nom Catégorie</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($d = mysqli_fetch_assoc($res)) { ?>
                        <tr>
                            <td><span class="badge bg-primary"><?php echo $d['idcategorie']; ?></span></td>
                            <td><strong><?php echo $d['nomcategorie']; ?></strong></td>
                            <td>
                                <a href="categorie_modifier.php?id=<?php echo $d['idcategorie']; ?>" class="btn btn-sm btn-success"><i class="bi bi-pencil-square"></i></a>
                                <a href="categorie_confirm.php?id=<?php echo $d['idcategorie']; ?>" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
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