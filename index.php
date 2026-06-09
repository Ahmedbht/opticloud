<?php
session_start();
if (!isset($_SESSION['idutilisateur'])) {
    header("Location: login.php");
    exit;
}
require("connexion.php");

$row = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM client"));
$nb_clients = $row[0];
$row = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM vente"));
$nb_ventes = $row[0];
$row = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM monture"));
$nb_montures = $row[0];
$row = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM lentille"));
$nb_lentilles = $row[0];
$row = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM verre"));
$nb_verres = $row[0];
$row = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM ordonnance"));
$nb_ordonnances = $row[0];
$row = mysqli_fetch_row(mysqli_query($con, "SELECT COALESCE(SUM(total),0) FROM vente WHERE statut='payée'"));
$total_ventes = $row[0];
$row = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM devis WHERE statut='en attente'"));
$devis_attente = $row[0];
$row = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM commande WHERE statut='en attente' OR statut='en cours'"));
$commandes_encours = $row[0];
$row = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM paiement WHERE statut='partiel'"));
$paiements_partiels = $row[0];
$row = mysqli_fetch_row(mysqli_query($con, "SELECT COALESCE(SUM(montant_paye),0) FROM paiement"));
$total_encaisse = $row[0];
$row = mysqli_fetch_row(mysqli_query($con, "SELECT COUNT(*) FROM facture"));
$nb_factures = $row[0];

$last_commandes = mysqli_query($con, "SELECT co.*, c.nom, c.prenom FROM commande co LEFT JOIN client c ON co.idclient = c.idclient ORDER BY co.date_commande DESC LIMIT 5");
$partial_payments = mysqli_query($con, "SELECT p.*, c.nom, c.prenom FROM paiement p LEFT JOIN commande co ON p.idcommande = co.idcommande LEFT JOIN client c ON co.idclient = c.idclient WHERE p.statut = 'partiel' ORDER BY p.date_paiement DESC LIMIT 5");
$low_stock = mysqli_query($con, "SELECT reference, modele, stock FROM monture WHERE stock < 5 ORDER BY stock ASC");

// Ventes last 6 months for chart
$ventes_chart = array();
for ($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $label = date('M', strtotime("-$i months"));
    $r = mysqli_fetch_row(mysqli_query($con, "SELECT COALESCE(SUM(total),0) FROM vente WHERE DATE_FORMAT(date_vente,'%Y-%m') = '$month'"));
    $ventes_chart[] = array('label' => $label, 'value' => $r[0]);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>OptiCloud — Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #070b14;
            --bg2: #0d1426;
            --bg3: #131d35;
            --blue: #2563eb;
            --blue2: #3b82f6;
            --border: rgba(255,255,255,0.07);
            --text: #f0f0f8;
            --muted: #8b8b9e;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: var(--bg); color: var(--text); font-family: 'DM Sans', sans-serif; min-height: 100vh; }
        h1,h2,h3,h4,h5,h6 { font-family: 'Bricolage Grotesque', sans-serif; }

        /* TOPNAV */
        .topnav {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            height: 60px;
            background: rgba(7,11,20,0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 30px;
        }
        .topnav-left { display: flex; align-items: center; gap: 32px; }
        .topnav-brand { display: flex; align-items: center; gap: 8px; text-decoration: none; }
        .topnav-brand-icon { width: 30px; height: 30px; background: var(--blue); border-radius: 7px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.9rem; }
        .topnav-brand span { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 0.95rem; color: var(--text); letter-spacing: 1px; }
        .topnav-links { display: flex; align-items: center; gap: 4px; }
        .topnav-links a { color: var(--muted); text-decoration: none; font-size: 0.82rem; padding: 6px 12px; border-radius: 7px; transition: all 0.2s; display: flex; align-items: center; gap: 6px; }
        .topnav-links a:hover { background: rgba(255,255,255,0.06); color: var(--text); }
        .topnav-links a.active { background: rgba(37,99,235,0.15); color: #93c5fd; }
        .topnav-right { display: flex; align-items: center; gap: 12px; }
        .user-pill { display: flex; align-items: center; gap: 8px; background: var(--bg3); border: 1px solid var(--border); border-radius: 50px; padding: 5px 14px 5px 6px; }
        .user-avatar { width: 28px; height: 28px; background: var(--blue); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.75rem; font-weight: 700; color: white; }
        .user-name { font-size: 0.82rem; font-weight: 500; }
        .user-role { font-size: 0.72rem; color: var(--muted); }
        .btn-logout { background: none; border: 1px solid rgba(220,53,69,0.3); color: #f87171; padding: 6px 12px; border-radius: 7px; font-size: 0.8rem; cursor: pointer; text-decoration: none; transition: all 0.2s; font-family: 'DM Sans', sans-serif; display: flex; align-items: center; gap: 5px; }
        .btn-logout:hover { background: rgba(220,53,69,0.1); border-color: #f87171; }

        /* MAIN */
        .main { padding: 80px 30px 30px; max-width: 1400px; margin: 0 auto; }

        /* PAGE HEADER */
        .page-header { margin-bottom: 28px; }
        .page-header h2 { font-size: 1.6rem; font-weight: 800; letter-spacing: -0.5px; margin-bottom: 4px; }
        .page-header p { color: var(--muted); font-size: 0.85rem; }

        /* STAT CARDS */
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 20px; }
        .stat-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            text-decoration: none;
            color: inherit;
            transition: all 0.25s;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: var(--accent-color, var(--blue));
            opacity: 0;
            transition: opacity 0.25s;
        }
        .stat-card:hover { border-color: rgba(255,255,255,0.12); transform: translateY(-2px); color: inherit; }
        .stat-card:hover::before { opacity: 1; }
        .stat-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 14px; }
        .stat-icon { width: 38px; height: 38px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 1rem; }
        .stat-trend { font-size: 0.72rem; padding: 3px 8px; border-radius: 50px; }
        .stat-value { font-family: 'Bricolage Grotesque', sans-serif; font-size: 2rem; font-weight: 800; letter-spacing: -1px; margin-bottom: 4px; }
        .stat-label { font-size: 0.8rem; color: var(--muted); }

        /* SECOND ROW STATS */
        .stats-grid2 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 20px; }

        /* CONTENT GRID */
        .content-grid { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
        .content-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 14px;
            overflow: hidden;
        }
        .content-card.wide { grid-column: span 2; }
        .card-header { padding: 16px 20px; border-bottom: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; }
        .card-header h6 { font-size: 0.88rem; font-weight: 600; margin: 0; }
        .card-header a { font-size: 0.78rem; color: var(--blue2); text-decoration: none; }
        .card-body { padding: 16px 20px; }

        /* TABLE */
        .mini-table { width: 100%; border-collapse: collapse; }
        .mini-table th { font-size: 0.72rem; color: var(--muted); font-weight: 500; padding: 6px 8px; text-align: left; border-bottom: 1px solid var(--border); }
        .mini-table td { font-size: 0.82rem; padding: 10px 8px; border-bottom: 1px solid rgba(255,255,255,0.03); }
        .mini-table tr:last-child td { border-bottom: none; }
        .mini-table tr:hover td { background: rgba(255,255,255,0.02); }

        /* BADGE */
        .badge { display: inline-block; padding: 3px 8px; border-radius: 5px; font-size: 0.72rem; font-weight: 500; }
        .badge-success { background: rgba(34,197,94,0.15); color: #4ade80; }
        .badge-warning { background: rgba(234,179,8,0.15); color: #facc15; }
        .badge-danger { background: rgba(239,68,68,0.15); color: #f87171; }
        .badge-info { background: rgba(59,130,246,0.15); color: #93c5fd; }
        .badge-secondary { background: rgba(148,163,184,0.1); color: #94a3b8; }

        /* CHART */
        .chart-wrap { padding: 10px 0; }
        .chart-bars { display: flex; align-items: flex-end; gap: 8px; height: 100px; }
        .chart-bar-wrap { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 6px; }
        .chart-bar { width: 100%; border-radius: 4px 4px 0 0; background: linear-gradient(180deg, var(--blue2), var(--blue)); transition: all 0.5s; min-height: 4px; }
        .chart-label { font-size: 0.68rem; color: var(--muted); }

        /* ALERT ITEMS */
        .alert-item { display: flex; justify-content: space-between; align-items: center; padding: 10px 0; border-bottom: 1px solid rgba(255,255,255,0.04); }
        .alert-item:last-child { border-bottom: none; }
        .alert-item-info h6 { font-size: 0.83rem; font-weight: 600; margin-bottom: 2px; }
        .alert-item-info p { font-size: 0.75rem; color: var(--muted); margin: 0; }

        /* COUNTER ANIMATION */
        .counter { display: inline-block; }

        @media(max-width: 1200px) {
            .stats-grid, .stats-grid2 { grid-template-columns: repeat(2, 1fr); }
            .content-grid { grid-template-columns: 1fr; }
            .content-card.wide { grid-column: span 1; }
        }
        @media(max-width: 768px) {
            .topnav-links { display: none; }
            .stats-grid, .stats-grid2 { grid-template-columns: repeat(2, 1fr); }
            .main { padding: 70px 15px 20px; }
        }
    </style>
</head>
<body>

<!-- TOP NAV -->
<nav class="topnav">
    <div class="topnav-left">
        <a href="index.php" class="topnav-brand">
            <div class="topnav-brand-icon"><i class="bi bi-eyeglasses"></i></div>
            <span>OPTICLOUD</span>
        </a>
        <div class="topnav-links">
            <a href="index.php" class="active"><i class="bi bi-grid-fill"></i> Dashboard</a>
            <a href="verre/verre_list.php"><i class="bi bi-circle"></i> Verres</a>
            <a href="monture/monture_list.php"><i class="bi bi-eyeglasses"></i> Montures</a>
            <a href="lentille/lentille_list.php"><i class="bi bi-eye"></i> Lentilles</a>
            <a href="client/client_list.php"><i class="bi bi-people"></i> Clients</a>
            <a href="devis/devis_list.php"><i class="bi bi-file-text"></i> Devis</a>
            <a href="commande/commande_list.php"><i class="bi bi-bag"></i> Commandes</a>
            <a href="facture/facture_list.php"><i class="bi bi-receipt"></i> Factures</a>
            <a href="utilisateur/utilisateur_list.php"><i class="bi bi-person-gear"></i> Admin</a>
        </div>
    </div>
    <div class="topnav-right">
        <div class="user-pill">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['prenom'], 0, 1)); ?></div>
            <div>
                <div class="user-name"><?php echo $_SESSION['prenom'].' '.$_SESSION['nom']; ?></div>
                <div class="user-role"><?php echo $_SESSION['role']; ?></div>
            </div>
        </div>
        <a href="logout.php" class="btn-logout"><i class="bi bi-box-arrow-right"></i> Quitter</a>
    </div>
</nav>

<!-- MAIN -->
<div class="main">

    <div class="page-header">
        <h2>Bonjour, <?php echo $_SESSION['prenom']; ?> 👋</h2>
        <p>Voici un aperçu de votre activité — <?php echo date('l d F Y'); ?></p>
    </div>

    <!-- ROW 1 STATS -->
    <div class="stats-grid">
        <a href="client/client_list.php" class="stat-card" style="--accent-color: #3b82f6;">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(59,130,246,0.12); color:#3b82f6;"><i class="bi bi-people-fill"></i></div>
                <span class="stat-trend" style="background:rgba(34,197,94,0.1); color:#4ade80;">+<?php echo $nb_clients; ?></span>
            </div>
            <div class="stat-value counter" data-target="<?php echo $nb_clients; ?>">0</div>
            <div class="stat-label">Clients enregistrés</div>
        </a>
        <a href="vente/vente_list.php" class="stat-card" style="--accent-color: #22c55e;">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(34,197,94,0.12); color:#22c55e;"><i class="bi bi-cart-check-fill"></i></div>
                <span class="stat-trend" style="background:rgba(34,197,94,0.1); color:#4ade80;">Total</span>
            </div>
            <div class="stat-value counter" data-target="<?php echo $nb_ventes; ?>">0</div>
            <div class="stat-label">Ventes effectuées</div>
        </a>
        <a href="commande/commande_list.php" class="stat-card" style="--accent-color: #f59e0b;">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(245,158,11,0.12); color:#f59e0b;"><i class="bi bi-bag-fill"></i></div>
                <span class="stat-trend" style="background:rgba(245,158,11,0.1); color:#fbbf24;">En cours</span>
            </div>
            <div class="stat-value counter" data-target="<?php echo $commandes_encours; ?>">0</div>
            <div class="stat-label">Commandes en cours</div>
        </a>
        <div class="stat-card" style="--accent-color: #a855f7;">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(168,85,247,0.12); color:#a855f7;"><i class="bi bi-cash-stack"></i></div>
                <span class="stat-trend" style="background:rgba(168,85,247,0.1); color:#c084fc;">MAD</span>
            </div>
            <div class="stat-value" style="font-size:1.5rem;"><?php echo number_format($total_encaisse, 0); ?></div>
            <div class="stat-label">Total encaissé</div>
        </div>
    </div>

    <!-- ROW 2 STATS -->
    <div class="stats-grid2">
        <a href="devis/devis_list.php" class="stat-card" style="--accent-color: #06b6d4;">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(6,182,212,0.12); color:#06b6d4;"><i class="bi bi-file-text-fill"></i></div>
            </div>
            <div class="stat-value counter" data-target="<?php echo $devis_attente; ?>">0</div>
            <div class="stat-label">Devis en attente</div>
        </a>
        <a href="facture/facture_list.php" class="stat-card" style="--accent-color: #ec4899;">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(236,72,153,0.12); color:#ec4899;"><i class="bi bi-receipt-cutoff"></i></div>
            </div>
            <div class="stat-value counter" data-target="<?php echo $nb_factures; ?>">0</div>
            <div class="stat-label">Factures générées</div>
        </a>
        <a href="commande/commande_list.php" class="stat-card" style="--accent-color: #f87171;">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(248,113,113,0.12); color:#f87171;"><i class="bi bi-hourglass-split"></i></div>
            </div>
            <div class="stat-value counter" data-target="<?php echo $paiements_partiels; ?>">0</div>
            <div class="stat-label">Paiements partiels</div>
        </a>
        <a href="ordonnance/ordonnance_list.php" class="stat-card" style="--accent-color: #34d399;">
            <div class="stat-top">
                <div class="stat-icon" style="background:rgba(52,211,153,0.12); color:#34d399;"><i class="bi bi-file-medical-fill"></i></div>
            </div>
            <div class="stat-value counter" data-target="<?php echo $nb_ordonnances; ?>">0</div>
            <div class="stat-label">Ordonnances</div>
        </a>
    </div>

    <!-- CONTENT GRID -->
    <div class="content-grid">

        <!-- Chart -->
        <div class="content-card">
            <div class="card-header">
                <h6><i class="bi bi-bar-chart-fill me-2" style="color:#3b82f6;"></i>Ventes 6 derniers mois</h6>
            </div>
            <div class="card-body">
                <div class="chart-wrap">
                    <?php
                    $max = 0;
                    foreach ($ventes_chart as $v) { if ($v['value'] > $max) $max = $v['value']; }
                    if ($max == 0) $max = 1;
                    ?>
                    <div class="chart-bars">
                        <?php foreach ($ventes_chart as $v) {
                            $height = round(($v['value'] / $max) * 100);
                        ?>
                        <div class="chart-bar-wrap">
                            <div class="chart-bar" style="height:<?php echo $height; ?>px;" title="<?php echo number_format($v['value'],0); ?> MAD"></div>
                            <div class="chart-label"><?php echo $v['label']; ?></div>
                        </div>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Last commandes -->
        <div class="content-card wide">
            <div class="card-header">
                <h6><i class="bi bi-bag me-2" style="color:#f59e0b;"></i>Dernières commandes</h6>
                <a href="commande/commande_list.php">Voir tout →</a>
            </div>
            <div class="card-body">
                <table class="mini-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Client</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($v = mysqli_fetch_assoc($last_commandes)) { ?>
                        <tr>
                            <td><span class="badge badge-secondary">#<?php echo $v['idcommande']; ?></span></td>
                            <td><strong><?php echo $v['nom'].' '.$v['prenom']; ?></strong></td>
                            <td style="color:var(--muted)"><?php echo $v['date_commande']; ?></td>
                            <td><strong><?php echo number_format($v['total'],2); ?> MAD</strong></td>
                            <td>
                                <?php
                                $s = $v['statut'];
                                $b = $s=='livrée' ? 'badge-success' : ($s=='en cours' ? 'badge-info' : ($s=='annulée' ? 'badge-danger' : 'badge-warning'));
                                echo '<span class="badge '.$b.'">'.$s.'</span>';
                                ?>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Paiements partiels -->
        <div class="content-card">
            <div class="card-header">
                <h6><i class="bi bi-cash-coin me-2" style="color:#f87171;"></i>Paiements partiels</h6>
                <a href="commande/commande_list.php">Voir tout →</a>
            </div>
            <div class="card-body">
                <?php
                $rows = mysqli_num_rows($partial_payments);
                if ($rows == 0) { ?>
                    <div style="text-align:center; padding:20px; color:var(--muted); font-size:0.85rem;">
                        <i class="bi bi-check-circle" style="color:#4ade80; font-size:1.5rem; display:block; margin-bottom:8px;"></i>
                        Aucun impayé !
                    </div>
                <?php } else {
                    while ($p = mysqli_fetch_assoc($partial_payments)) { ?>
                    <div class="alert-item">
                        <div class="alert-item-info">
                            <h6><?php echo $p['nom'].' '.$p['prenom']; ?></h6>
                            <p>Reste : <strong style="color:#f87171;"><?php echo number_format($p['reste'],2); ?> MAD</strong></p>
                        </div>
                        <span class="badge badge-warning">Partiel</span>
                    </div>
                    <?php }
                } ?>
            </div>
        </div>

        <!-- Stock faible -->
        <div class="content-card">
            <div class="card-header">
                <h6><i class="bi bi-exclamation-triangle me-2" style="color:#facc15;"></i>Stock faible</h6>
                <a href="monture/monture_list.php">Voir tout →</a>
            </div>
            <div class="card-body">
                <?php
                $rows = mysqli_num_rows($low_stock);
                if ($rows == 0) { ?>
                    <div style="text-align:center; padding:20px; color:var(--muted); font-size:0.85rem;">
                        <i class="bi bi-check-circle" style="color:#4ade80; font-size:1.5rem; display:block; margin-bottom:8px;"></i>
                        Stock OK !
                    </div>
                <?php } else {
                    while ($s = mysqli_fetch_assoc($low_stock)) { ?>
                    <div class="alert-item">
                        <div class="alert-item-info">
                            <h6><?php echo $s['modele']; ?></h6>
                            <p style="color:var(--muted)"><?php echo $s['reference']; ?></p>
                        </div>
                        <span class="badge <?php echo $s['stock']==0 ? 'badge-danger' : 'badge-warning'; ?>"><?php echo $s['stock']; ?> unités</span>
                    </div>
                    <?php }
                } ?>
            </div>
        </div>

        <!-- Quick links -->
        <div class="content-card">
            <div class="card-header">
                <h6><i class="bi bi-lightning-fill me-2" style="color:#a855f7;"></i>Accès rapide</h6>
            </div>
            <div class="card-body">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                    <a href="client/ajouter_form.php" style="background:var(--bg3); border:1px solid var(--border); border-radius:9px; padding:12px; text-decoration:none; color:var(--text); font-size:0.8rem; display:flex; align-items:center; gap:6px; transition:all 0.2s;" onmouseover="this.style.borderColor='rgba(59,130,246,0.4)'" onmouseout="this.style.borderColor='var(--border)'">
                        <i class="bi bi-person-plus" style="color:#3b82f6;"></i> Nouveau client
                    </a>
                    <a href="ordonnance/ajouter_form.php" style="background:var(--bg3); border:1px solid var(--border); border-radius:9px; padding:12px; text-decoration:none; color:var(--text); font-size:0.8rem; display:flex; align-items:center; gap:6px; transition:all 0.2s;" onmouseover="this.style.borderColor='rgba(52,211,153,0.4)'" onmouseout="this.style.borderColor='var(--border)'">
                        <i class="bi bi-file-medical" style="color:#34d399;"></i> Ordonnance
                    </a>
                    <a href="devis/ajouter_form.php" style="background:var(--bg3); border:1px solid var(--border); border-radius:9px; padding:12px; text-decoration:none; color:var(--text); font-size:0.8rem; display:flex; align-items:center; gap:6px; transition:all 0.2s;" onmouseover="this.style.borderColor='rgba(6,182,212,0.4)'" onmouseout="this.style.borderColor='var(--border)'">
                        <i class="bi bi-file-text" style="color:#06b6d4;"></i> Nouveau devis
                    </a>
                    <a href="vente/ajouter_form.php" style="background:var(--bg3); border:1px solid var(--border); border-radius:9px; padding:12px; text-decoration:none; color:var(--text); font-size:0.8rem; display:flex; align-items:center; gap:6px; transition:all 0.2s;" onmouseover="this.style.borderColor='rgba(34,197,94,0.4)'" onmouseout="this.style.borderColor='var(--border)'">
                        <i class="bi bi-cart-plus" style="color:#22c55e;"></i> Nouvelle vente
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
// Counter animation
document.querySelectorAll('.counter').forEach(function(el) {
    var target = parseInt(el.getAttribute('data-target'));
    var duration = 1200;
    var start = 0;
    var increment = target / (duration / 16);
    var timer = setInterval(function() {
        start += increment;
        if (start >= target) { start = target; clearInterval(timer); }
        el.textContent = Math.floor(start);
    }, 16);
});
</script>

</body>
</html>
<?php mysqli_close($con); ?>