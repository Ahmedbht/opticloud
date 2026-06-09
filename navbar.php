<?php
$folder = basename(dirname($_SERVER['PHP_SELF']));
function isActive($f) { global $folder; return $folder === $f ? 'active' : ''; }
$root = ($folder === 'OPTICLOUD' || $folder === 'opticloud') ? '' : '../';
?>
<style>
.topnav {
    position: fixed; top: 0; left: 0; right: 0; z-index: 100;
    height: 60px;
    background: rgba(7,11,20,0.92);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(255,255,255,0.07);
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 24px;
}
.topnav-brand { display: flex; align-items: center; gap: 8px; text-decoration: none; flex-shrink: 0; }
.topnav-brand-icon { width: 28px; height: 28px; background: #2563eb; border-radius: 7px; display: flex; align-items: center; justify-content: center; color: white; font-size: 0.85rem; }
.topnav-brand span { font-family: 'Outfit', sans-serif; font-weight: 700; font-size: 0.9rem; color: white; letter-spacing: 1px; }
.topnav-links { display: flex; align-items: center; gap: 2px; overflow-x: auto; flex: 1; margin: 0 16px; }
.topnav-links a { color: rgba(255,255,255,0.55); text-decoration: none; font-size: 0.78rem; padding: 5px 10px; border-radius: 6px; transition: all 0.2s; display: flex; align-items: center; gap: 5px; white-space: nowrap; }
.topnav-links a:hover { background: rgba(255,255,255,0.07); color: white; }
.topnav-links a.active { background: rgba(37,99,235,0.2); color: #93c5fd; }
.topnav-right { display: flex; align-items: center; gap: 10px; flex-shrink: 0; }
.user-pill { display: flex; align-items: center; gap: 7px; background: rgba(255,255,255,0.05); border: 1px solid rgba(255,255,255,0.08); border-radius: 50px; padding: 4px 12px 4px 5px; }
.user-avatar { width: 26px; height: 26px; background: #2563eb; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.72rem; font-weight: 700; color: white; }
.user-name { font-size: 0.78rem; font-weight: 500; color: white; }
.user-role { font-size: 0.68rem; color: rgba(255,255,255,0.45); }
.btn-logout { background: none; border: 1px solid rgba(220,53,69,0.3); color: #f87171; padding: 5px 10px; border-radius: 6px; font-size: 0.75rem; cursor: pointer; text-decoration: none; transition: all 0.2s; display: flex; align-items: center; gap: 4px; }
.btn-logout:hover { background: rgba(220,53,69,0.1); }
body { background: #070b14 !important; color: #f0f0f8 !important; padding-top: 60px; }
.main-content { margin-left: 0 !important; padding: 25px; }
</style>

<nav class="topnav">
    <a href="<?php echo $root; ?>index.php" class="topnav-brand">
        <div class="topnav-brand-icon"><i class="bi bi-eyeglasses"></i></div>
        <span>OPTICLOUD</span>
    </a>
    <div class="topnav-links">
        <a href="<?php echo $root; ?>index.php"><i class="bi bi-grid-fill"></i> Dashboard</a>
        <a href="<?php echo $root; ?>verre/verre_list.php" class="<?php echo isActive('verre'); ?>"><i class="bi bi-circle"></i> Verres</a>
        <a href="<?php echo $root; ?>monture/monture_list.php" class="<?php echo isActive('monture'); ?>"><i class="bi bi-eyeglasses"></i> Montures</a>
        <a href="<?php echo $root; ?>lentille/lentille_list.php" class="<?php echo isActive('lentille'); ?>"><i class="bi bi-eye"></i> Lentilles</a>
        <a href="<?php echo $root; ?>marque/marque_list.php" class="<?php echo isActive('marque'); ?>"><i class="bi bi-award"></i> Marques</a>
        <a href="<?php echo $root; ?>categorie/categorie_list.php" class="<?php echo isActive('categorie'); ?>"><i class="bi bi-grid-3x3"></i> Catégories</a>
        <a href="<?php echo $root; ?>fournisseur/fournisseur_list.php" class="<?php echo isActive('fournisseur'); ?>"><i class="bi bi-truck"></i> Fournisseurs</a>
        <a href="<?php echo $root; ?>client/client_list.php" class="<?php echo isActive('client'); ?>"><i class="bi bi-people"></i> Clients</a>
        <a href="<?php echo $root; ?>ordonnance/ordonnance_list.php" class="<?php echo isActive('ordonnance'); ?>"><i class="bi bi-file-medical"></i> Ordonnances</a>
        <a href="<?php echo $root; ?>vente/vente_list.php" class="<?php echo isActive('vente'); ?>"><i class="bi bi-cart"></i> Ventes</a>
        <a href="<?php echo $root; ?>devis/devis_list.php" class="<?php echo isActive('devis'); ?>"><i class="bi bi-file-text"></i> Devis</a>
        <a href="<?php echo $root; ?>commande/commande_list.php" class="<?php echo isActive('commande'); ?>"><i class="bi bi-bag"></i> Commandes</a>
        <a href="<?php echo $root; ?>facture/facture_list.php" class="<?php echo isActive('facture'); ?>"><i class="bi bi-receipt"></i> Factures</a>
        <a href="<?php echo $root; ?>utilisateur/utilisateur_list.php" class="<?php echo isActive('utilisateur'); ?>"><i class="bi bi-person-gear"></i> Admin</a>
    </div>
    <div class="topnav-right">
        <div class="user-pill">
            <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['prenom'], 0, 1)); ?></div>
            <div>
                <div class="user-name"><?php echo $_SESSION['prenom'].' '.$_SESSION['nom']; ?></div>
                <div class="user-role"><?php echo $_SESSION['role']; ?></div>
            </div>
        </div>
        <a href="<?php echo $root; ?>logout.php" class="btn-logout"><i class="bi bi-box-arrow-right"></i></a>
    </div>
</nav>