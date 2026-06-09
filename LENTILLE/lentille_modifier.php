<?php require("../auth/session_check.php"); ?>
<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "SELECT * FROM lentille WHERE idlentille = '".$id."'";
$res = mysqli_query($con, $r);
$dataS = mysqli_fetch_assoc($res);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Modifier Lentille</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow col-md-6 mx-auto">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Modifier lentille</h4>
        </div>
        <div class="card-body">
            <form method="post" action="lentille_update.php">

                <input type="hidden" name="id" value="<?php echo $dataS['idlentille']; ?>">

                <div class="mb-3">
                    <label class="form-label">ID lentille</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-hash"></i></span>
                        <input type="text" class="form-control" value="<?php echo $dataS['idlentille']; ?>" readonly>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-tag"></i></span>
                        <input type="text" name="nom" class="form-control" value="<?php echo $dataS['nom']; ?>" required>
                    </div>
                </div>

                <!-- FK: Marque depuis DB -->
                <div class="mb-3">
                    <label class="form-label">Marque</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-building"></i></span>
                        <select name="marque" class="form-select" required>
                            <option value="">-- Choisir une marque --</option>
                            <?php
                            $res_marque = mysqli_query($con, "SELECT idmarque, nom FROM marque ORDER BY nom");
                            while ($m = mysqli_fetch_assoc($res_marque)) {
                                $sel = ($dataS['marque'] == $m['idmarque']) ? 'selected' : '';
                                echo '<option value="'.$m['idmarque'].'" '.$sel.'>'.$m['idmarque'].' - '.$m['nom'].'</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Type</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-list-ul"></i></span>
                        <select name="type" class="form-select" required>
                            <option value="journalière"  <?php if($dataS['type']=='journalière')   echo 'selected'; ?>>Journalière</option>
                            <option value="hebdomadaire" <?php if($dataS['type']=='hebdomadaire')  echo 'selected'; ?>>Hebdomadaire</option>
                            <option value="mensuelle"    <?php if($dataS['type']=='mensuelle')     echo 'selected'; ?>>Mensuelle</option>
                            <option value="annuelle"     <?php if($dataS['type']=='annuelle')      echo 'selected'; ?>>Annuelle</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Matériau</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-layers"></i></span>
                        <input type="text" name="materiau" class="form-control" value="<?php echo $dataS['materiau']; ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Correction</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-eye"></i></span>
                        <select name="correction" class="form-select" required>
                            <option value="sphérique"   <?php if($dataS['correction']=='sphérique')   echo 'selected'; ?>>Sphérique</option>
                            <option value="torique"     <?php if($dataS['correction']=='torique')     echo 'selected'; ?>>Torique</option>
                            <option value="multifocale" <?php if($dataS['correction']=='multifocale') echo 'selected'; ?>>Multifocale</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Couleur</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-palette"></i></span>
                        <input type="text" name="couleur" class="form-control" value="<?php echo $dataS['couleur']; ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Diamètre (mm)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-circle"></i></span>
                        <input type="number" step="0.1" name="diametre" class="form-control" value="<?php echo $dataS['diametre']; ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Rayon de courbure (mm)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-bezier"></i></span>
                        <input type="number" step="0.01" name="rayon_courbure" class="form-control" value="<?php echo $dataS['rayon_courbure']; ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Puissance min (dioptries)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-dash-circle"></i></span>
                        <input type="number" step="0.01" name="puissance_min" class="form-control" value="<?php echo $dataS['puissance_min']; ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Puissance max (dioptries)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-plus-circle"></i></span>
                        <input type="number" step="0.01" name="puissance_max" class="form-control" value="<?php echo $dataS['puissance_max']; ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prix (MAD)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-currency-exchange"></i></span>
                        <input type="number" step="0.01" name="prix" class="form-control" value="<?php echo $dataS['prix']; ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-box-seam"></i></span>
                        <input type="number" name="stock" class="form-control" value="<?php echo $dataS['stock']; ?>" required>
                    </div>
                </div>

                <!-- FK: Fournisseur depuis DB -->
                <div class="mb-3">
                    <label class="form-label">Fournisseur</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-truck"></i></span>
                        <select name="idfournisseur" class="form-select" required>
                            <option value="">-- Choisir un fournisseur --</option>
                            <?php
                            $res_fourn = mysqli_query($con, "SELECT idfournisseur, nom FROM fournisseur ORDER BY nom");
                            while ($f = mysqli_fetch_assoc($res_fourn)) {
                                $sel = ($dataS['idfournisseur'] == $f['idfournisseur']) ? 'selected' : '';
                                echo '<option value="'.$f['idfournisseur'].'" '.$sel.'>'.$f['idfournisseur'].' - '.$f['nom'].'</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                        <input type="text" name="description" class="form-control" value="<?php echo $dataS['description']; ?>">
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="lentille_list.php" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> Retour
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-save"></i> Enregistrer
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>
</body>
</html>
<?php mysqli_close($con); ?>