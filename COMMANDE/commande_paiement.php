<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Paiement Commande</title>
<?php
$id = $_GET['id'];
require("../connexion.php");

$r = "SELECT co.*, c.nom, c.prenom FROM commande co LEFT JOIN client c ON co.idclient = c.idclient WHERE co.idcommande = '".$id."'";
$res = mysqli_query($con, $r);
$commande = mysqli_fetch_assoc($res);

// Get existing payments
$r2 = "SELECT * FROM paiement WHERE idcommande = '".$id."' ORDER BY date_paiement ASC";
$res2 = mysqli_query($con, $r2);

// Total already paid
$r3 = "SELECT COALESCE(SUM(montant_paye),0) as total_paye FROM paiement WHERE idcommande = '".$id."'";
$res3 = mysqli_query($con, $r3);
$row3 = mysqli_fetch_assoc($res3);
$total_paye = $row3['total_paye'];
$reste = $commande['total'] - $total_paye;
?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-cash-coin me-2"></i>Paiement</h5>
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

    <!-- Summary cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div style="background:white; border-radius:14px; padding:22px; box-shadow:0 2px 15px rgba(0,0,0,0.06);">
                <div style="font-size:0.8rem; color:#888; margin-bottom:6px;">Total commande</div>
                <div style="font-size:1.8rem; font-weight:700; color:#0d3b6e;"><?php echo number_format($commande['total'],2); ?> MAD</div>
                <div style="font-size:0.8rem; color:#888;"><?php echo $commande['nom'].' '.$commande['prenom']; ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div style="background:white; border-radius:14px; padding:22px; box-shadow:0 2px 15px rgba(0,0,0,0.06);">
                <div style="font-size:0.8rem; color:#888; margin-bottom:6px;">Montant payé</div>
                <div style="font-size:1.8rem; font-weight:700; color:#198754;"><?php echo number_format($total_paye,2); ?> MAD</div>
                <div style="font-size:0.8rem; color:#888;">Total versé jusqu'ici</div>
            </div>
        </div>
        <div class="col-md-4">
            <div style="background:white; border-radius:14px; padding:22px; box-shadow:0 2px 15px rgba(0,0,0,0.06);">
                <div style="font-size:0.8rem; color:#888; margin-bottom:6px;">Reste à payer</div>
                <div style="font-size:1.8rem; font-weight:700; color:<?php echo $reste > 0 ? '#dc3545' : '#198754'; ?>;"><?php echo number_format($reste,2); ?> MAD</div>
                <div style="font-size:0.8rem; color:#888;"><?php echo $reste <= 0 ? '✅ Commande soldée' : 'En attente de paiement'; ?></div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        <!-- Add payment form -->
        <?php if ($reste > 0) { ?>
        <div class="col-md-5">
            <div class="page-card">
                <div class="page-card-header">
                    <h4><i class="bi bi-plus-circle me-2"></i>Nouveau paiement</h4>
                </div>
                <div class="page-card-body">
                    <form method="post" action="paiement_add.php">
                        <input type="hidden" name="idcommande" value="<?php echo $id; ?>">
                        <input type="hidden" name="montant_total" value="<?php echo $commande['total']; ?>">

                        <div class="mb-3">
                            <label class="form-label">Montant payé (MAD)</label>
                            <input type="number" step="0.01" name="montant_paye" class="form-control" max="<?php echo $reste; ?>" required>
                            <div style="font-size:0.78rem; color:#888; margin-top:4px;">Maximum : <?php echo number_format($reste,2); ?> MAD</div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date paiement</label>
                            <input type="date" name="date_paiement" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Mode de paiement</label>
                            <select name="mode_paiement" class="form-select">
                                <option value="espèces">Espèces</option>
                                <option value="chèque">Chèque</option>
                                <option value="virement">Virement</option>
                                <option value="carte">Carte</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Remarques</label>
                            <input type="text" name="remarques" class="form-control">
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-save"></i> Enregistrer le paiement
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <?php } ?>

        <!-- Payment history -->
        <div class="col-md-<?php echo $reste > 0 ? '7' : '12'; ?>">
            <div class="page-card">
                <div class="page-card-header">
                    <h4><i class="bi bi-clock-history me-2"></i>Historique des paiements</h4>
                    <a href="commande_list.php" class="btn btn-sm btn-light"><i class="bi bi-arrow-left"></i> Retour</a>
                </div>
                <div class="page-card-body">
                    <?php if (mysqli_num_rows($res2) == 0) { ?>
                        <div class="alert alert-info">Aucun paiement enregistré pour cette commande.</div>
                    <?php } else { ?>
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Montant payé</th>
                                <th>Reste</th>
                                <th>Mode</th>
                                <th>Statut</th>
                                <th>Remarques</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($p = mysqli_fetch_assoc($res2)) { ?>
                            <tr>
                                <td><?php echo $p['date_paiement']; ?></td>
                                <td><strong style="color:#198754;"><?php echo number_format($p['montant_paye'],2); ?> MAD</strong></td>
                                <td style="color:#dc3545;"><?php echo number_format($p['reste'],2); ?> MAD</td>
                                <td><?php echo $p['mode_paiement']; ?></td>
                                <td>
                                    <?php
                                    $b = $p['statut']=='complet' ? 'bg-success' : 'bg-warning text-dark';
                                    echo '<span class="badge '.$b.'">'.$p['statut'].'</span>';
                                    ?>
                                </td>
                                <td style="font-size:0.82rem; color:#888;"><?php echo $p['remarques']; ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                    <?php } ?>
                </div>
            </div>
        </div>

    </div>

</div>
</body>
</html>
<?php mysqli_close($con); ?>