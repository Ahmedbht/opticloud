<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Liste des utilisateurs</title>
<?php
require("../connexion.php");
$r = "SELECT * FROM utilisateur ORDER BY nom, prenom";
$res = mysqli_query($con, $r);
$nombre = mysqli_num_rows($res);
?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-person-gear me-2"></i>Utilisateurs</h5>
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
            <h4><i class="bi bi-person-gear me-2"></i>Liste des utilisateurs
                <span class="badge bg-white text-primary ms-2"><?php echo $nombre; ?></span>
            </h4>
            <a href="ajouter_form.php" class="btn btn-sm btn-light">
                <i class="bi bi-person-plus"></i> Ajouter
            </a>
        </div>
        <div class="page-card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Login</th>
                            <th>Rôle</th>
                            <th>Actif</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($d = mysqli_fetch_assoc($res)) { ?>
                        <tr>
                            <td><span class="badge bg-primary"><?php echo $d['idutilisateur']; ?></span></td>
                            <td><strong><?php echo $d['nom']; ?></strong></td>
                            <td><?php echo $d['prenom']; ?></td>
                            <td><?php echo $d['login']; ?></td>
                            <td>
                                <?php
                                $r = $d['role'];
                                $b = $r=='admin' ? 'bg-danger' : ($r=='opticien' ? 'bg-primary' : 'bg-success');
                                echo '<span class="badge '.$b.'">'.$r.'</span>';
                                ?>
                            </td>
                            <td>
                                <?php if($d['actif']==1) { ?>
                                    <span class="badge bg-success">Actif</span>
                                <?php } else { ?>
                                    <span class="badge bg-danger">Inactif</span>
                                <?php } ?>
                            </td>
                            <td>
                                <a href="utilisateur_modifier.php?id=<?php echo $d['idutilisateur']; ?>" class="btn btn-sm btn-success"><i class="bi bi-pencil-square"></i></a>
                                <a href="utilisateur_confirm.php?id=<?php echo $d['idutilisateur']; ?>" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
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