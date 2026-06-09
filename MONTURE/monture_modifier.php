<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Modifier Monture</title>
<?php
$id = $_GET['id'];
require("../connexion.php");
$r = "SELECT * FROM monture WHERE idmonture = '".$id."'";
$res = mysqli_query($con, $r);
$dataS = mysqli_fetch_assoc($res);
?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-eyeglasses me-2"></i>Montures</h5>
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
            <h4><i class="bi bi-pencil-square me-2"></i>Modifier monture</h4>
            <a href="monture_list.php" class="btn btn-sm btn-light">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>
        <div class="page-card-body">
            <form method="post" action="monture_update.php">

                <input type="hidden" name="id" value="<?php echo $dataS['idmonture']; ?>">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Référence</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-hash"></i></span>
                            <input type="text" name="reference" class="form-control" value="<?php echo $dataS['reference']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Modèle</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-tag"></i></span>
                            <input type="text" name="modele" class="form-control" value="<?php echo $dataS['modele']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Couleur</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-palette"></i></span>
                            <input type="text" name="couleur" class="form-control" value="<?php echo $dataS['couleur']; ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Matériau</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-layers"></i></span>
                            <input type="text" name="materiau" class="form-control" value="<?php echo $dataS['materiau']; ?>">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Genre</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-people"></i></span>
                            <select name="genre" class="form-select" required>
                                <option value="homme"  <?php if($dataS['genre']=='homme')  echo 'selected'; ?>>Homme</option>
                                <option value="femme"  <?php if($dataS['genre']=='femme')  echo 'selected'; ?>>Femme</option>
                                <option value="enfant" <?php if($dataS['genre']=='enfant') echo 'selected'; ?>>Enfant</option>
                                <option value="mixte"  <?php if($dataS['genre']=='mixte')  echo 'selected'; ?>>Mixte</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Prix (MAD)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-currency-exchange"></i></span>
                            <input type="number" step="0.01" name="prix" class="form-control" value="<?php echo $dataS['prix']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Stock</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-box-seam"></i></span>
                            <input type="number" name="stock" class="form-control" value="<?php echo $dataS['stock']; ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Marque</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-building"></i></span>
                            <select name="idmarque" class="form-select" required>
                                <option value="">-- Choisir --</option>
                                <?php
                                $res_marque = mysqli_query($con, "SELECT idmarque, nom FROM marque ORDER BY nom");
                                while ($m = mysqli_fetch_assoc($res_marque)) {
                                    $sel = ($dataS['idmarque'] == $m['idmarque']) ? 'selected' : '';
                                    echo '<option value="'.$m['idmarque'].'" '.$sel.'>'.$m['idmarque'].' - '.$m['nom'].'</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Fournisseur</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-truck"></i></span>
                            <select name="idfournisseur" class="form-select" required>
                                <option value="">-- Choisir --</option>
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
                    <div class="col-md-6">
                        <label class="form-label">Catégorie</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-grid"></i></span>
                            <select name="idcategorie" class="form-select" required>
                                <option value="">-- Choisir --</option>
                                <?php
                                $res_cat = mysqli_query($con, "SELECT idcategorie, nomcategorie FROM categorie ORDER BY nomcategorie");
                                while ($c = mysqli_fetch_assoc($res_cat)) {
                                    $sel = ($dataS['idcategorie'] == $c['idcategorie']) ? 'selected' : '';
                                    echo '<option value="'.$c['idcategorie'].'" '.$sel.'>'.$c['idcategorie'].' - '.$c['nomcategorie'].'</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                            <input type="text" name="description" class="form-control" value="<?php echo $dataS['description']; ?>">
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="monture_list.php" class="btn btn-secondary">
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