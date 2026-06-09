<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Modifier Verre</title>
<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "SELECT * FROM verre WHERE idverre = '".$id."'";
$res = mysqli_query($con, $r);
$dataS = mysqli_fetch_assoc($res);
?>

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

    <div class="page-card col-md-7 mx-auto">
        <div class="page-card-header">
            <h4><i class="bi bi-pencil-square me-2"></i>Modifier verre</h4>
            <a href="verre_list.php" class="btn btn-sm btn-light">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>
        <div class="page-card-body">
            <form method="post" action="verre_update.php">

                <input type="hidden" name="id" value="<?php echo $dataS['idverre']; ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">ID verre</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-hash"></i></span>
                            <input type="text" name="idverre" class="form-control"
                                   value="<?php echo $dataS['idverre']; ?>" readonly>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nom verre</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                            <input type="text" name="nom" class="form-control"
                                   value="<?php echo $dataS['nom']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Type</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-list-ul"></i></span>
                            <input type="text" name="type" class="form-control"
                                   value="<?php echo $dataS['type']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Indice</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                            <input type="number" step="0.01" name="indice" class="form-control"
                                   value="<?php echo $dataS['indice']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Traitement</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
                            <input type="text" name="traitement" class="form-control"
                                   value="<?php echo $dataS['traitement']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Prix (MAD)</label>
                        <div class="input-group">