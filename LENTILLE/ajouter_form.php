<?php require("../connexion.php"); ?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ajouter Lentille</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow col-md-6 mx-auto">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Ajouter une lentille</h4>
        </div>
        <div class="card-body">
            <form method="post" action="lentille_add.php">

                <div class="mb-3">
                    <label class="form-label">ID lentille</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-hash"></i></span>
                        <input type="text" name="idlentille" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nom</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-tag"></i></span>
                        <input type="text" name="nom" class="form-control" required>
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
                                echo '<option value="'.$m['idmarque'].'">'.$m['idmarque'].' - '.$m['nom'].'</option>';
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
                            <option value="">-- Choisir --</option>
                            <option value="journalière">Journalière</option>
                            <option value="hebdomadaire">Hebdomadaire</option>
                            <option value="mensuelle">Mensuelle</option>
                            <option value="annuelle">Annuelle</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Matériau</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-layers"></i></span>
                        <input type="text" name="materiau" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Correction</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-eye"></i></span>
                        <select name="correction" class="form-select" required>
                            <option value="">-- Choisir --</option>
                            <option value="sphérique">Sphérique</option>
                            <option value="torique">Torique</option>
                            <option value="multifocale">Multifocale</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Couleur</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-palette"></i></span>
                        <input type="text" name="couleur" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Diamètre (mm)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-circle"></i></span>
                        <input type="number" step="0.1" name="diametre" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Rayon de courbure (mm)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-bezier"></i></span>
                        <input type="number" step="0.01" name="rayon_courbure" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Puissance min (dioptries)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-dash-circle"></i></span>
                        <input type="number" step="0.01" name="puissance_min" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Puissance max (dioptries)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-plus-circle"></i></span>
                        <input type="number" step="0.01" name="puissance_max" class="form-control">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prix (MAD)</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-currency-exchange"></i></span>
                        <input type="number" step="0.01" name="prix" class="form-control" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stock</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-box-seam"></i></span>
                        <input type="number" name="stock" class="form-control" value="0" required>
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
                                echo '<option value="'.$f['idfournisseur'].'">'.$f['idfournisseur'].' - '.$f['nom'].'</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                        <input type="text" name="description" class="form-control">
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