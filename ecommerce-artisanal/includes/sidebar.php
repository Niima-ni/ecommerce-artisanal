<div class="sidebar">
    <div class="logo">Médin'Art</div>
    <ul class="menu">
        <li>
            <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="produits.php" class="<?= basename($_SERVER['PHP_SELF']) == 'produits.php' ? 'active' : '' ?>">
                <i class="fas fa-box"></i> Produits
            </a>
        </li>
        <li>
            <a href="clients.php" class="<?= basename($_SERVER['PHP_SELF']) == 'clients.php' ? 'active' : '' ?>">
                <i class="fas fa-users"></i> Clients
            </a>
        </li>
        <li>
            <a href="commandes.php" class="<?= basename($_SERVER['PHP_SELF']) == 'commandes.php' ? 'active' : '' ?>">
                <i class="fas fa-shopping-cart"></i> Commandes
            </a>
        </li>
        <li>
            <a href="stock.php" class="<?= basename($_SERVER['PHP_SELF']) == 'stock.php' ? 'active' : '' ?>">
                <i class="fas fa-warehouse"></i> Stock
            </a>
        </li>
        <li>
            <a href="fournisseurs.php" class="<?= basename($_SERVER['PHP_SELF']) == 'fournisseurs.php' ? 'active' : '' ?>">
                <i class="fas fa-truck"></i> Fournisseurs
            </a>
        </li>
        <li>
            <a href="suivi_commandes_fournisseurs.php" class="<?= basename($_SERVER['PHP_SELF']) == 'suivi_commandes_fournisseurs.php' ? 'active' : '' ?>">
                <i class="fas fa-clipboard-list"></i> Suivi Fournisseurs
            </a>
        </li>
        <li>
            <a href="logout.php">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </li>
    </ul>
</div>