<?php
$id = $_GET['id'];
require("../connexion.php");

$r = "select * from verre where idverre = '".$id."'";
$res = mysqli_query($con, $r);
$dataS = mysqli_fetch_assoc($res);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Modifier opticien</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow col-md-6 mx-auto">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">
                <i class="bi bi-pencil-square"></i> Modifier opticien
            </h4>
        </div>

        <div class="card-body">

            <form method="post" action="verre_update.php">

                <!-- ID verre -->
                <div class="mb-3">
                    <label class="form-label">ID Opticien</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-hash"></i>
                        </span>
                        <input type="text" 
                               name="idopticien" 
                               class="form-control"
                               value="<?php echo $dataS['idopticien']; ?>" 
                               >
                    </div>
                </div>

                <!-- Champ caché -->
                <input type="hidden" 
                       name="id" 
                       value="<?php echo $dataS['idopticien']; ?>">

                <!-- NOM verre -->
                <div class="mb-3">
                    <label class="form-label">Nom Magasin</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" 
                               name="nommagasin" 
                               class="form-control"
                               value="<?php echo $dataS['nommagasin']; ?>" 
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Responsable</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" 
                               name="responsable" 
                               class="form-control"
                               value="<?php echo $dataS['responsable']; ?>" 
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Telephone</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" 
                               name="telephone" 
                               class="form-control"
                               value="<?php echo $dataS['telephone']; ?>" 
                               required>
                    </div>
                </div>

                  <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" 
                               name="email" 
                               class="form-control"
                               value="<?php echo $dataS['email']; ?>" 
                               required>
                    </div>
                </div>

                  <div class="mb-3">
                    <label class="form-label">Adresse</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" 
                               name="adresse" 
                               class="form-control"
                               value="<?php echo $dataS['adresse']; ?>" 
                               required>
                    </div>
                </div>

                  <div class="mb-3">
                    <label class="form-label">Ville</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" 
                               name="ville" 
                               class="form-control"
                               value="<?php echo $dataS['ville']; ?>" 
                               required>
                    </div>
                </div>
                  <div class="mb-3">
                    <label class="form-label">Pays</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" 
                               name="pays" 
                               class="form-control"
                               value="<?php echo $dataS['pays']; ?>" 
                               required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Date Inscription</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" 
                               name="dateinscription" 
                               class="form-control"
                               value="<?php echo $dataS['dateinscription']; ?>" 
                               required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Statut</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" 
                               name="statut" 
                               class="form-control"
                               value="<?php echo $dataS['statut']; ?>" 
                               required>
                    </div>
                </div>
                
                <div class="mb-3">
                    <label class="form-label">Licence</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-tag"></i>
                        </span>
                        <input type="text" 
                               name="licence" 
                               class="form-control"
                               value="<?php echo $dataS['licence']; ?>" 
                               required>
                    </div>
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="verre_list.php" class="btn btn-secondary">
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

<?php
mysqli_close($con);
?>