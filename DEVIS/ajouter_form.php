<?php require("../auth/session_check.php"); ?>
<?php require("../header.php"); ?>
<title>Ajouter Devis</title>
<?php require("../connexion.php"); ?>

<?php require("../navbar.php"); ?>

<div class="main-content">

    <div class="topbar">
        <h5><i class="bi bi-file-text me-2"></i>Devis</h5>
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
            <h4><i class="bi bi-plus-circle me-2"></i>Ajouter un devis</h4>
            <a href="devis_list.php" class="btn btn-sm btn-light">
                <i class="bi bi-arrow-left"></i> Retour
            </a>
        </div>
        <div class="page-card-body">
            <form method="post" action="devis_add.php">

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label">Client</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <select name="idclient" class="form-select" required>
                                <option value="">-- Choisir un client --</option>
                                <?php
                                $res_client = mysqli_query($con, "SELECT idclient, nom, prenom FROM client ORDER BY nom, prenom");
                                while ($c = mysqli_fetch_assoc($res_client)) {
                                    echo '<option value="'.$c['idclient'].'">'.$c['nom'].' '.$c['prenom'].'</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Ordonnance (optionnel)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-file-medical"></i></span>
                            <select name="idordonnance" class="form-select">
                                <option value="">-- Aucune --</option>
                                <?php
                                $res_ord = mysqli_query($con, "SELECT o.idordonnance, c.nom, c.prenom, o.date_ordonnance FROM ordonnance o LEFT JOIN client c ON o.idclient = c.idclient ORDER BY o.date_ordonnance DESC");
                                while ($o = mysqli_fetch_assoc($res_ord)) {
                                    echo '<option value="'.$o['idordonnance'].'">#'.$o['idordonnance'].' - '.$o['nom'].' '.$o['prenom'].' ('.$o['date_ordonnance'].')</option>';
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Date devis</label>
                        <input type="date" name="date_devis" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Statut</label>
                        <select name="statut" class="form-select">
                            <option value="en attente">En attente</option>
                            <option value="validé">Validé</option>
                            <option value="refusé">Refusé</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Remarques</label>
                        <input type="text" name="remarques" class="form-control">
                    </div>
                </div>

                <h5 class="mb-3"><i class="bi bi-list-ul me-2"></i>Produits</h5>
                <table class="table table-bordered" id="table-details">
                    <thead class="table-light">
                        <tr>
                            <th>Type produit</th>
                            <th>Produit</th>
                            <th>Quantité</th>
                            <th>Prix unitaire</th>
                            <th>Sous-total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="lignes">
                        <tr class="ligne">
                            <td>
                                <select name="type_produit[]" class="form-select type-select" required>
                                    <option value="">-- Type --</option>
                                    <option value="monture">Monture</option>
                                    <option value="verre">Verre</option>
                                    <option value="lentille">Lentille</option>
                                </select>
                            </td>
                            <td>
                                <select name="idproduit[]" class="form-select produit-select" required>
                                    <option value="">-- Choisir type d'abord --</option>
                                </select>
                            </td>
                            <td><input type="number" name="quantite[]" class="form-control qte" value="1" min="1" required></td>
                            <td><input type="number" step="0.01" name="prix_unitaire[]" class="form-control prix" value="0" required></td>
                            <td><input type="number" step="0.01" name="sous_total[]" class="form-control sous-total" value="0" readonly></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-danger btn-remove"><i class="bi bi-trash"></i></button>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end fw-bold">Total :</td>
                            <td><input type="number" step="0.01" name="total" id="total" class="form-control fw-bold" value="0" readonly></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>

                <button type="button" class="btn btn-secondary mb-4" id="btn-add-ligne">
                    <i class="bi bi-plus-circle"></i> Ajouter une ligne
                </button>

                <div class="d-flex justify-content-between">
                    <a href="devis_list.php" class="btn btn-secondary">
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

<script>
const produits = {
    monture: <?php
        $r = mysqli_query($con, "SELECT idmonture as id, modele as nom, prix FROM monture ORDER BY modele");
        $arr = array();
        while($row = mysqli_fetch_assoc($r)) $arr[] = $row;
        echo json_encode($arr);
    ?>,
    verre: <?php
        $r = mysqli_query($con, "SELECT idverre as id, nom, prix FROM verre ORDER BY nom");
        $arr = array();
        while($row = mysqli_fetch_assoc($r)) $arr[] = $row;
        echo json_encode($arr);
    ?>,
    lentille: <?php
        $r = mysqli_query($con, "SELECT idlentille as id, nom, prix FROM lentille ORDER BY nom");
        $arr = array();
        while($row = mysqli_fetch_assoc($r)) $arr[] = $row;
        echo json_encode($arr);
    ?>
};

function updateProduitSelect(typeSelect) {
    const type = typeSelect.value;
    const row = typeSelect.closest('tr');
    const produitSelect = row.querySelector('.produit-select');
    const prixInput = row.querySelector('.prix');
    produitSelect.innerHTML = '<option value="">-- Choisir --</option>';
    prixInput.value = 0;
    if (produits[type]) {
        produits[type].forEach(function(p) {
            var opt = document.createElement('option');
            opt.value = p.id;
            opt.dataset.prix = p.prix;
            opt.textContent = p.id + ' - ' + p.nom + ' (' + p.prix + ' MAD)';
            produitSelect.appendChild(opt);
        });
    }
    updateSousTotal(row);
}

function updatePrixFromProduit(produitSelect) {
    const row = produitSelect.closest('tr');
    const selected = produitSelect.options[produitSelect.selectedIndex];
    const prix = selected ? (selected.dataset.prix || 0) : 0;
    row.querySelector('.prix').value = prix;
    updateSousTotal(row);
}

function updateSousTotal(row) {
    const qte = parseFloat(row.querySelector('.qte').value) || 0;
    const prix = parseFloat(row.querySelector('.prix').value) || 0;
    row.querySelector('.sous-total').value = (qte * prix).toFixed(2);
    updateTotal();
}

function updateTotal() {
    var total = 0;
    document.querySelectorAll('.sous-total').forEach(function(el) {
        total += parseFloat(el.value) || 0;
    });
    document.getElementById('total').value = total.toFixed(2);
}

function getTemplateLigne() {
    return '<tr class="ligne"><td><select name="type_produit[]" class="form-select type-select" required><option value="">-- Type --</option><option value="monture">Monture</option><option value="verre">Verre</option><option value="lentille">Lentille</option></select></td><td><select name="idproduit[]" class="form-select produit-select" required><option value="">-- Choisir type d\'abord --</option></select></td><td><input type="number" name="quantite[]" class="form-control qte" value="1" min="1" required></td><td><input type="number" step="0.01" name="prix_unitaire[]" class="form-control prix" value="0" required></td><td><input type="number" step="0.01" name="sous_total[]" class="form-control sous-total" value="0" readonly></td><td class="text-center"><button type="button" class="btn btn-sm btn-danger btn-remove"><i class="bi bi-trash"></i></button></td></tr>';
}

document.getElementById('btn-add-ligne').addEventListener('click', function() {
    document.getElementById('lignes').insertAdjacentHTML('beforeend', getTemplateLigne());
    bindEvents();
});

function bindEvents() {
    document.querySelectorAll('.type-select').forEach(function(el) { el.onchange = function() { updateProduitSelect(this); }; });
    document.querySelectorAll('.produit-select').forEach(function(el) { el.onchange = function() { updatePrixFromProduit(this); }; });
    document.querySelectorAll('.qte, .prix').forEach(function(el) { el.oninput = function() { updateSousTotal(this.closest('tr')); }; });
    document.querySelectorAll('.btn-remove').forEach(function(el) { el.onclick = function() { if(document.querySelectorAll('.ligne').length > 1) { this.closest('tr').remove(); updateTotal(); } }; });
}
bindEvents();
</script>
</body>
</html>