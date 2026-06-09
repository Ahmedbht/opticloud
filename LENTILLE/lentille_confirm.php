<?php require("../auth/session_check.php"); ?>
<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "SELECT l.*, ma.nom AS nom_marque, f.nom AS nom_fournisseur
      FROM lentille l
      LEFT JOIN marque ma ON l.marque = ma.idmarque
      LEFT JOIN fournisseur f ON l.idfournisseur = f.idfournisseur
      WHERE l.idlentille = '".$id."'";
$res = mysqli_query($con, $r);
$dataS = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Confirmation Suppression</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow col-md-6 mx-auto border-danger">
        <div class="card-header bg-danger text-white">
            <h4 class="mb-0"><i class="bi bi-exclamation-triangle-fill"></i> Confirmation de suppression</h4>
        </div>
        <div class="card-body">

            <div class="alert alert-warning">
                <i class="bi bi-info-circle"></i> Vous êtes sur le point de supprimer cette lentille.
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">ID lentille</label>
                <input type="text" class="form-control" value="<?php echo $dataS['idlentille']; ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Nom</label>
                <input type="text" class="form-control" value="<?php echo $dataS['nom']; ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Marque</label>
                <input type="text" class="form-control" value="<?php echo $dataS['nom_marque']; ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Type</label>
                <input type="text" class="form-control" value="<?php echo $dataS['type']; ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Matériau</label>
                <input type="text" class="form-control" value="<?php echo $dataS['materiau']; ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Correction</label>
                <input type="text" class="form-control" value="<?php echo $dataS['correction']; ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Couleur</label>
                <input type="text" class="form-control" value="<?php echo $dataS['couleur']; ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Diamètre</label>
                <input type="text" class="form-control" value="<?php echo $dataS['diametre']; ?> mm" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Rayon de courbure</label>
                <input type="text" class="form-control" value="<?php echo $dataS['rayon_courbure']; ?> mm" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Puissance min</label>
                <input type="text" class="form-control" value="<?php echo $dataS['puissance_min']; ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Puissance max</label>
                <input type="text" class="form-control" value="<?php echo $dataS['puissance_max']; ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Prix</label>
                <input type="text" class="form-control" value="<?php echo $dataS['prix']; ?> MAD" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Stock</label>
                <input type="text" class="form-control" value="<?php echo $dataS['stock']; ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Fournisseur</label>
                <input type="text" class="form-control" value="<?php echo $dataS['nom_fournisseur']; ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label fw-bold">Description</label>
                <input type="text" class="form-control" value="<?php echo $dataS['description']; ?>" disabled>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <a href="lentille_delete.php?id=<?php echo $id; ?>" class="btn btn-danger">
                    <i class="bi bi-trash"></i> Oui, Supprimer
                </a>
                <a href="lentille_list.php" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> Annuler
                </a>
            </div>

        </div>
    </div>
</div>
</body>
</html>
<?php mysqli_close($con); ?>