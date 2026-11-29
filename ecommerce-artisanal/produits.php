<?php
require_once 'config.php';
verifier_connexion();

// Gestion de la recherche
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$where = '';
if (!empty($search)) {
    $where = " WHERE p.nom LIKE :search OR p.description LIKE :search";
}

$query = "
    SELECT p.*, c.nom as categorie_nom, f.nom as fournisseur_nom
    FROM produits p
    LEFT JOIN categories c ON p.categorie_id = c.id
    LEFT JOIN fournisseurs f ON p.fournisseur_id = f.id
    $where
    ORDER BY p.nom
";

$stmt = $dbh->prepare($query);
if (!empty($search)) {
    $searchTerm = '%' . $search . '%';
    $stmt->bindParam(':search', $searchTerm);
}
$stmt->execute();
$produits = $stmt->fetchAll();

$categories = $dbh->query("SELECT * FROM categories ORDER BY nom")->fetchAll();
$fournisseurs = $dbh->query("SELECT * FROM fournisseurs ORDER BY nom")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produits - Médin'Art</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Styles spécifiques à produits.php */
        .form-client {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-top: 30px;
        }
        
        .search-container {
            display: flex;
            margin-bottom: 20px;
            gap: 10px;
        }
        
        .search-container input {
            flex: 1;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
        }
        
        .search-container button {
            padding: 12px 20px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .search-container button:hover {
            background-color: var(--secondary);
        }
        
        .btn-retour {
            display: inline-block;
            background-color: var(--primary);
            color: white;
            padding: 10px 15px;
            border-radius: 6px;
            text-decoration: none;
            margin-bottom: 15px;
            transition: background-color 0.3s;
        }
        
        .btn-retour:hover {
            background-color: var(--secondary);
        }
        
        .search-results {
            margin-left: 10px;
            color: #666;
            font-style: italic;
        }
        
        .produit-image-cell {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-box"></i> Gestion des Produits</h1>
                <div class="user-info">
                    <img src="assets/images/user.png" alt="User">
                    <span><?= htmlspecialchars($_SESSION['username'] ?? '') ?></span>
                </div>
            </div>

            <!-- Section Inventaire en HAUT -->
            <div class="card">
                <h2><i class="fas fa-list"></i> Inventaire</h2>
                
                <div class="search-container">
                    <form method="GET" action="produits.php" style="display: flex; width: 100%;">
                        <input type="text" name="search" placeholder="Rechercher un produit..." value="<?= htmlspecialchars($search) ?>">
                        <button type="submit"><i class="fas fa-search"></i> Rechercher</button>
                    </form>
                </div>
                
                <?php if (!empty($search)): ?>
                    <div>
                        <a href="produits.php" class="btn-retour">
                            <i class="fas fa-arrow-left"></i> Retour à la liste complète
                        </a>
                        <span class="search-results">Résultats pour : "<?= htmlspecialchars($search) ?>"</span>
                    </div>
                <?php endif; ?>
                
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Description</th>
                                <th>Prix (MAD)</th>
                                <th>Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($produits)): ?>
                                <tr>
                                    <td colspan="5" style="text-align: center;">Aucun produit trouvé</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($produits as $p): ?>
                                <tr>
                                    <td style="display: flex; align-items: center; gap: 12px;">
                                        <?php if (!empty($p['image_path'])): ?>
                                            <img src="/ecommerce-artisanal/<?= htmlspecialchars($p['image_path']) ?>" 
                                                 alt="Produit" 
                                                 class="produit-image-cell"
                                                 onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'100\' height=\'100\' viewBox=\'0 0 100 100\'><rect width=\'100\' height=\'100\' fill=\'%23eee\'/><text x=\'50\' y=\'60\' font-family=\'Arial\' font-size=\'14\' text-anchor=\'middle\' fill=\'%23000\'>Image</text></svg>'">
                                        <?php else: ?>
                                            <div style="width:100px; height:100px; background:#eee; display:flex; align-items:center; justify-content:center; border-radius:5px; border:1px solid #ddd;">
                                                <i class="fas fa-image" style="color:#aaa; font-size:24px;"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <strong><?= htmlspecialchars($p['nom']) ?></strong><br>
                                            <small><?= htmlspecialchars($p['categorie_nom'] ?? 'Non catégorisé') ?></small>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($p['description'] ?? 'Aucune description') ?></td>
                                    <td><?= number_format($p['prix_unitaire'], 2, ',', ' ') ?></td>
                                    <td><?= $p['quantite'] ?></td>
                                    <td class="actions">
                                        <a href="modifier_produit.php?id=<?= $p['id'] ?>" class="btn-edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="traitement_produit.php?action=supprimer&id=<?= $p['id'] ?>" 
                                           class="btn-delete" 
                                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ? \nCette action est irréversible.')">
                                           <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Section Nouveau Produit en BAS -->
            <div class="form-client">
                <h2><i class="fas fa-plus-circle"></i> Nouveau Produit</h2>
                <form action="traitement_produit.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="ajouter">

                    <div class="form-row">
                        <div class="form-group">
                            <label>Nom du produit</label>
                            <input type="text" name="nom" required>
                        </div>
                        <div class="form-group">
                            <label>Catégorie</label>
                            <select name="categorie_id" required>
                                <option value="">Choisir une catégorie</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Fournisseur</label>
                            <select name="fournisseur_id">
                                <option value="">Aucun fournisseur</option>
                                <?php foreach ($fournisseurs as $f): ?>
                                    <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['nom']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Date de fabrication</label>
                            <input type="date" name="date_fabrication" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Quantité initiale</label>
                            <input type="number" name="quantite" min="0" required>
                        </div>
                        <div class="form-group">
                            <label>Prix (MAD)</label>
                            <input type="number" name="prix_unitaire" step="0.01" min="0" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3"></textarea>
                    </div>

                    <div class="form-group">
                        <label>Image du produit</label>
                        <input type="file" name="image" accept="image/*" title="Choisir une image">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i> Enregistrer
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html> stock.php : <?php
require_once 'config.php';
verifier_connexion();

// Seuil d'alerte
$seuil_alerte = 5;

// Traitement ajout de stock + enregistrement commande fournisseur
if (
    $_SERVER['REQUEST_METHOD'] == 'POST' && 
    isset($_POST['ajouter_stock']) && 
    isset($_POST['produit_id'], $_POST['quantite'], $_POST['fournisseur_id'])
) {
    $produit_id = $_POST['produit_id'];
    $quantite = (int) $_POST['quantite'];
    $fournisseur_id = $_POST['fournisseur_id'];

    if ($produit_id && $quantite > 0 && $fournisseur_id) {
        // Mise à jour stock
        $stmt = $dbh->prepare("UPDATE produits SET quantite = quantite + :qte WHERE id = :pid");
        $stmt->execute(['qte' => $quantite, 'pid' => $produit_id]);

        // Historique stock
        $stmt = $dbh->prepare("INSERT INTO mouvements_stock (produit_id, type, quantite, date) VALUES (?, 'ajout', ?, NOW())");
        $stmt->execute([$produit_id, $quantite]);

        // Enregistrement de la commande fournisseur (comme livrée directement)
        $stmt = $dbh->prepare("INSERT INTO commandes_fournisseurs (fournisseur_id, produit_id, quantite, statut, date_commande) VALUES (?, ?, ?, 'livree', NOW())");
        $stmt->execute([$fournisseur_id, $produit_id, $quantite]);

        $success = true;
    }
}

// Données
$produits = $dbh->query("SELECT p.*, c.nom AS categorie FROM produits p LEFT JOIN categories c ON p.categorie_id = c.id")->fetchAll();
$produits_stock_faible = array_filter($produits, fn($p) => $p['quantite'] <= $seuil_alerte);
$historique = $dbh->query("SELECT m.*, p.nom AS produit FROM mouvements_stock m JOIN produits p ON m.produit_id = p.id ORDER BY m.date DESC LIMIT 10")->fetchAll();
$fournisseurs = $dbh->query("SELECT * FROM fournisseurs ORDER BY nom")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion du Stock</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .reappro-form {
            background: #fff;
            padding: 20px;
            margin: 25px 0;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.05);
        }
        .reappro-form h2 {
            margin-bottom: 15px;
            font-size: 20px;
        }
        .reappro-form .form-group {
            margin-bottom: 15px;
        }
        .reappro-form select,
        .reappro-form input[type="number"] {
            width: 100%;
            padding: 10px;
            font-size: 14px;
        }
        .reappro-form button {
            padding: 10px 18px;
            background-color: #600000;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .reappro-form button:hover {
            background-color: #790000;
        }
        .btn-export {
            background:rgb(72, 21, 26);
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            position: relative;
            transition: background 0.3s ease, transform 0.3s ease;
            margin-bottom: 15px;
            display: inline-block;
        }
        .btn-export:hover {
            background:rgb(79, 24, 29);
            transform: scale(1.05);
        }
        .text-danger { color: #dc3545; }
        .text-warning { color: #ffc107; }
        .bg-warning-light { background-color: rgba(255,193,7,0.1); }
        .alert-success {
            padding: 10px;
            background: #d4edda;
            color: #155724;
            margin: 15px 0;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
        }
        .rupture {
            text-decoration: line-through;
            opacity: 0.7;
        }
        .produit-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .produit-image {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .produit-info {
            display: flex;
            flex-direction: column;
        }
        .produit-info strong {
            margin-bottom: 4px;
        }
        .produit-info small {
            color: #666;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
<div class="container">
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <div class="header">
            <h1><i class="fas fa-warehouse"></i> Gestion du Stock</h1>
            <div class="user-info">
                <img src="assets/images/user.png" alt="User">
                <span><?= htmlspecialchars($_SESSION['username'] ?? '') ?></span>
            </div>
        </div>

        <!-- Export -->
        <a href="generate_pdf.php" class="btn-export"><i class="fas fa-file-pdf"></i> Exporter en PDF</a>

        <!-- Message succès -->
        <?php if (!empty($success)): ?>
        <div class="alert-success">
            Le stock a été mis à jour et la commande fournisseur enregistrée !
        </div>
        <?php endif; ?>

        <!-- Inventaire Complet -->
        <div class="card">
            <h2><i class="fas fa-list"></i> Inventaire Complet</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Stock</th>
                            <th>Prix Unitaire</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($produits as $p): ?>
                        <tr class="<?= $p['quantite'] <= $seuil_alerte ? 'bg-warning-light' : '' ?>">
                            <td>
                                <div class="produit-cell">
                                    <?php if (!empty($p['image_path'])): ?>
                                        <?php $imagePath = '/ecommerce-artisanal/'.$p['image_path']; ?>
                                        <img src="<?= $imagePath ?>" 
                                             alt="Produit" 
                                             class="produit-image"
                                             onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'80\' height=\'80\' viewBox=\'0 0 80 80\'><rect width=\'80\' height=\'80\' fill=\'%23eee\'/><text x=\'40\' y=\'45\' font-family=\'Arial\' font-size=\'12\' text-anchor=\'middle\' fill=\'%23000\'>Image</text></svg>'">
                                    <?php else: ?>
                                        <div style="width:80px; height:80px; background:#eee; display:flex; align-items:center; justify-content:center; border-radius:5px; border:1px solid #ddd;">
                                            <i class="fas fa-image" style="color:#aaa; font-size:20px;"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="produit-info">
                                        <strong class="<?= $p['quantite'] == 0 ? 'rupture' : '' ?>"><?= htmlspecialchars($p['nom']) ?></strong>
                                        <small><?= htmlspecialchars($p['categorie'] ?? 'Non catégorisé') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td><?= $p['quantite'] ?></td>
                            <td><?= number_format($p['prix_unitaire'], 2, ',', ' ') ?> MAD</td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Réapprovisionnement -->
        <div class="reappro-form">
            <h2><i class="fas fa-plus-circle"></i> Réapprovisionner un produit</h2>
            <form method="POST">
                <div class="form-group">
                    <label>Produit</label>
                    <select name="produit_id" required>
                        <option value="">-- Sélectionner --</option>
                        <?php foreach ($produits as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Fournisseur</label>
                    <select name="fournisseur_id" required>
                        <option value="">-- Sélectionner --</option>
                        <?php foreach ($fournisseurs as $f): ?>
                            <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['nom']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Quantité</label>
                    <input type="number" name="quantite" min="1" required>
                </div>
                <button type="submit" name="ajouter_stock" class="btn-ajouter-stock">Ajouter au stock</button>
            </form>
        </div>

        <!-- Produits en rupture imminente -->
        <?php if (count($produits_stock_faible) > 0): ?>
            <div class="card alert">
                <h2><i class="fas fa-exclamation-triangle"></i> Produits en rupture imminente</h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Produit</th>
                                <th>Stock</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($produits_stock_faible as $p): ?>
                            <tr class="<?= $p['quantite'] == 0 ? 'text-danger' : 'text-warning' ?>">
                                <td>
                                    <div class="produit-cell">
                                        <?php if (!empty($p['image_path'])): ?>
                                            <?php $imagePath = '/ecommerce-artisanal/'.$p['image_path']; ?>
                                            <img src="<?= $imagePath ?>" 
                                                 alt="Produit" 
                                                 class="produit-image"
                                                 onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'80\' height=\'80\' viewBox=\'0 0 80 80\'><rect width=\'80\' height=\'80\' fill=\'%23eee\'/><text x=\'40\' y=\'45\' font-family=\'Arial\' font-size=\'12\' text-anchor=\'middle\' fill=\'%23000\'>Image</text></svg>'">
                                        <?php else: ?>
                                            <div style="width:80px; height:80px; background:#eee; display:flex; align-items:center; justify-content:center; border-radius:5px; border:1px solid #ddd;">
                                                <i class="fas fa-image" style="color:#aaa; font-size:20px;"></i>
                                            </div>
                                        <?php endif; ?>
                                        <div class="produit-info">
                                            <strong class="<?= $p['quantite'] == 0 ? 'rupture' : '' ?>"><?= htmlspecialchars($p['nom']) ?></strong>
                                            <small><?= htmlspecialchars($p['categorie'] ?? 'Non catégorisé') ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?= $p['quantite'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="card alert-success">
                <p><i class="fas fa-check-circle"></i> Aucun produit en stock critique.</p>
            </div>
        <?php endif; ?>

        <!-- Historique (Derniers Mouvements de Stock) -->
        <div class="card">
            <h2><i class="fas fa-history"></i> Derniers Mouvements de Stock</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Produit</th>
                            <th>Quantité commandée</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (count($historique) > 0): ?>
                        <?php foreach ($historique as $m): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($m['date'])) ?></td>
                                <td><?= htmlspecialchars($m['produit']) ?></td>
                                <td><?= $m['quantite'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3">Aucun mouvement enregistré.</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>