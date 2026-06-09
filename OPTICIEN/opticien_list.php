<?php
require("../connexion.php");
$r = "select * from verre";
$res = mysqli_query($con,$r);
$nombre = mysqli_num_rows($res);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Liste des Opticiens</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Liste des opticiens</h4>
            <div>
                <a href="ajouter_form.php" class="btn btn-light btn-sm">
                    <i class="bi bi-plus-circle"></i> Ajouter
                </a>
                <a href="verre_print.php" class="btn btn-warning btn-sm">
                    <i class="bi bi-printer"></i> Imprimer
                </a>
            </div>
        </div>

        <div class="card-body">

            <p class="fw-bold">
                Nombre d'opticien : 
                <span class="badge bg-secondary"><?php echo $nombre; ?></span>
            </p>

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>ID Opticien</th>
                            <th>Nom Magasin</th>
                            <th>Responsbale</th>
                            <th>Telephone</th>
                            <th>Email</th>
                            <th>Adresse</th>
                            <th>Ville</th>
                            <th>Pays</th>
                            <th>Date inscription</th>
                            <th>Statut</th>
                            <th>Licence</th>
                            <th width="120">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($dataS = mysqli_fetch_assoc($res)) { ?>
                            <tr>
                                <td class="text-center"><?php echo $dataS['idopticien']; ?></td>
                                <td><?php echo $dataS['nommagasin']; ?></td>
                                <td><?php echo $dataS['responsable']; ?></td>
                                <td><?php echo $dataS['telephone']; ?></td>
                                <td><?php echo $dataS['email']; ?></td>
                                <td><?php echo $dataS['adresse']; ?></td>
                                <td><?php echo $dataS['ville']; ?></td>
                                <td><?php echo $dataS['pays']; ?></td>
                                <td><?php echo $dataS['dateinscription']; ?></td>
                                <td><?php echo $dataS['statut']; ?></td>
                                <td><?php echo $dataS['licence']; ?></td>

                                <td class="text-center">
                                    
                                    <!-- Modifier -->
                                    <a href="verre_modifier.php?id=<?php echo $dataS['idopticien']; ?>" 
                                       class="btn btn-sm btn-success"
                                       title="Modifier">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <!-- Supprimer -->
                                    <a href="verre_confirm.php?id=<?php echo $dataS['idopticien']; ?>" 
                                       class="btn btn-sm btn-danger"
                                       title="Supprimer"
                                       onclick="return confirm('Confirmer la suppression ?');">
                                        <i class="bi bi-trash"></i>
                                    </a>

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

<?php
mysqli_close($con);
?>