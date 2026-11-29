<?php
require_once 'config.php';
verifier_connexion();

// Récupération des données
try {
    // Statistiques principales
    $commandes = $dbh->query("SELECT COUNT(*) as total FROM commandes")->fetch()['total'];
    $ventes = $dbh->query("SELECT SUM(montant_total) as total FROM commandes WHERE DATE(date_commande) = CURDATE()")->fetch()['total'];
    $clients = $dbh->query("SELECT COUNT(*) as total FROM clients")->fetch()['total'];

    // Ventes récentes avec images
    $ventes_recentes = $dbh->query("
        SELECT c.date_commande, cl.prenom, cl.nom, p.nom as produit, p.image_path, dc.prix_unitaire
        FROM details_commande dc
        JOIN commandes c ON dc.commande_id = c.id
        JOIN clients cl ON c.client_id = cl.id
        JOIN produits p ON dc.produit_id = p.id
        ORDER BY c.date_commande DESC
        LIMIT 5
    ")->fetchAll();

    // Meilleures ventes
    $meilleures_ventes = $dbh->query("
        SELECT p.nom, p.image_path, SUM(dc.quantite) as total_quantite, COUNT(dc.id) as nb_commandes
        FROM details_commande dc
        JOIN produits p ON dc.produit_id = p.id
        GROUP BY p.id
        ORDER BY total_quantite DESC, nb_commandes DESC
        LIMIT 3
    ")->fetchAll();

} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Médin'Art</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">Médin'Art</div>
            <ul class="menu">
                <li><a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a></li>
                <li><a href="produits.php" class="<?= basename($_SERVER['PHP_SELF']) == 'produits.php' ? 'active' : '' ?>">
                    <i class="fas fa-box"></i> Produits
                </a></li>
                <li><a href="clients.php" class="<?= basename($_SERVER['PHP_SELF']) == 'clients.php' ? 'active' : '' ?>">
                    <i class="fas fa-users"></i> Clients
                </a></li>
                <li><a href="commandes.php" class="<?= basename($_SERVER['PHP_SELF']) == 'commandes.php' ? 'active' : '' ?>">
                    <i class="fas fa-shopping-cart"></i> Commandes
                </a></li>
                <li><a href="stock.php" class="<?= basename($_SERVER['PHP_SELF']) == 'stock.php' ? 'active' : '' ?>">
                    <i class="fas fa-warehouse"></i> Stock
                </a></li>
                <li><a href="fournisseurs.php" class="<?= basename($_SERVER['PHP_SELF']) == 'fournisseurs.php' ? 'active' : '' ?>">
                    <i class="fas fa-truck"></i> Fournisseurs
                </a></li>
                <li><a href="suivi_fournisseurs.php" class="<?= basename($_SERVER['PHP_SELF']) == 'suivi_fournisseurs.php' ? 'active' : '' ?>">
                    <i class="fas fa-clipboard-list"></i> Suivi Fournisseurs
                </a></li>
                <li><a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                </a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
<h1 class="page-title"><i class="fas fa-tachometer-alt"></i> Tableau de Bord</h1>
                <div class="user-info">
                    <img src="assets/images/user.png" alt="User">
                    <span><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></span>
                </div>
            </div>

            <!-- Cartes de Statistiques -->
            <div class="cards">
                <div class="card-stat">
                    <div class="card-title">Commandes</div>
                    <div class="card-value"><?= number_format($commandes, 0, ',', ' ') ?></div>
                    <div class="card-info">Total des commandes</div>
                </div>
                <div class="card-stat">
                    <div class="card-title">Ventes Aujourd'hui</div>
                    <div class="card-value"><?= number_format($ventes ?? 0, 2, ',', ' ') ?> MAD</div>
                    <div class="card-info">Chiffre d'affaires</div>
                </div>
                <div class="card-stat">
                    <div class="card-title">Clients</div>
                    <div class="card-value"><?= number_format($clients, 0, ',', ' ') ?></div>
                    <div class="card-info">Clients enregistrés</div>
                </div>
            </div>

            <!-- Contenu Principal -->
            <div class="dashboard-content">
                <!-- Ventes Récentes -->
                <div class="table-container">
                    <h2><i class="fas fa-history"></i> Ventes récentes</h2>
                    <table>
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Date</th>
                                <th>Prix (MAD)</th>
                                <th>Client</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($ventes_recentes as $vente): ?>
                            <tr>
                                <td class="product-cell">
                                    <?php if (!empty($vente['image_path'])): ?>
                                        <img src="/ecommerce-artisanal/<?= htmlspecialchars($vente['image_path']) ?>" 
                                             alt="Produit" 
                                             class="table-img"
                                             onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'100\' height=\'100\' viewBox=\'0 0 100 100\'><rect width=\'100\' height=\'100\' fill=\'%23eee\'/><text x=\'50\' y=\'60\' font-family=\'Arial\' font-size=\'14\' text-anchor=\'middle\' fill=\'%23000\'>Image</text></svg>'">
                                    <?php else: ?>
                                        <div style="width:40px; height:40px; background:#eee; display:flex; align-items:center; justify-content:center; border-radius:4px;">
                                            <i class="fas fa-image" style="color:#aaa;"></i>
                                        </div>
                                    <?php endif; ?>
                                    <?= htmlspecialchars($vente['produit']) ?>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($vente['date_commande'])) ?></td>
                                <td><?= number_format($vente['prix_unitaire'], 2, ',', ' ') ?></td>
                                <td><?= htmlspecialchars($vente['prenom'].' '.$vente['nom']) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Meilleures Ventes -->
                <div class="top-products">
                    <h2><i class="fas fa-trophy"></i> Meilleures ventes</h2>
                    <?php foreach ($meilleures_ventes as $produit): ?>
                    <div class="product-item">
                        <?php if (!empty($produit['image_path'])): ?>
                            <img src="/ecommerce-artisanal/<?= htmlspecialchars($produit['image_path']) ?>" 
                                 alt="Produit" 
                                 class="product-img"
                                 onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'100\' height=\'100\' viewBox=\'0 0 100 100\'><rect width=\'100\' height=\'100\' fill=\'%23eee\'/><text x=\'50\' y=\'60\' font-family=\'Arial\' font-size=\'14\' text-anchor=\'middle\' fill=\'%23000\'>Image</text></svg>'">
                        <?php else: ?>
                            <div style="width:50px; height:50px; background:#eee; display:flex; align-items:center; justify-content:center; border-radius:5px;">
                                <i class="fas fa-image" style="color:#aaa;"></i>
                            </div>
                        <?php endif; ?>
                        <div class="product-info">
                            <div class="product-name"><?= htmlspecialchars($produit['nom']) ?></div>
                            <div class="product-stats">
                                <?= number_format($produit['total_quantite'], 0, ',', ' ') ?> unités vendues | 
                                <?= number_format($produit['nb_commandes'], 0, ',', ' ') ?> commandes
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
