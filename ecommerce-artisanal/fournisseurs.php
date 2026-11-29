<?php
require_once 'config.php';
verifier_connexion();

$message = "";

// AJOUT
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajouter'])) {
    $nom = $_POST['nom'];
    $adresse = $_POST['adresse'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    
    $stmt = $dbh->prepare("INSERT INTO fournisseurs (nom, adresse, email, telephone) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nom, $adresse, $email, $telephone]);
    header("Location: fournisseurs.php");
    exit();
}

// SUPPRESSION
if (isset($_GET['supprimer'])) {
    $id = $_GET['supprimer'];
    try {
        $stmt = $dbh->prepare("DELETE FROM fournisseurs WHERE id = ?");
        $stmt->execute([$id]);
        header("Location: fournisseurs.php");
        exit();
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') {
            $message = "❌ Impossible de supprimer ce fournisseur : il est lié à des commandes existantes.";
        } else {
            $message = "Erreur lors de la suppression : " . $e->getMessage();
        }
    }
}

// RÉCUPÉRATION
$fournisseurs = $dbh->query("SELECT * FROM fournisseurs ORDER BY nom")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Fournisseurs - Médin'Art</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Style personnalisé */
        .sidebar {
            background-color:rgb(94, 14, 14); /* Marron clair */
        }
        
        .sidebar .menu a {
            color:rgb(235, 213, 213); /* Rouge foncé */
        }
        
        .sidebar .menu a:hover, .sidebar .menu a.active {
            background-color:rgb(83, 13, 13);
            color:rgb(252, 204, 204);
        }
        
        .sidebar .logo {
            color:rgb(255, 215, 215);
            font-weight: bold;
        }
        
        .page-title {
            color: #600000(74, 16, 16);
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }
        
        .form-group input[type="text"],
        .form-group input[type="email"],
        .form-group input[type="tel"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 16px;
            box-sizing: border-box;
        }
        
        .form-group textarea {
            min-height: 80px;
            resize: vertical;
        }
        
        .form-row {
            display: flex;
            gap: 20px;
        }
        
        .form-row .form-group {
            flex: 1;
        }
        
        .btn-primary {
            background-color: #333;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s;
        }
        
        .btn-primary:hover {
            background-color: #555;
        }
        
        .actions a {
            color: #333;
            margin: 0 5px;
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 4px;
        }
        
        .btn-edit {
            background-color: #333;
            color: white !important;
        }
        
        .btn-delete {
            background-color: #333;
            color: white !important;
        }
        
        .btn-edit:hover, .btn-delete:hover {
            background-color: #555;
        }
        
        .produits-fournisseur {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px dashed #ddd;
        }
        
        .produit-item {
            display: flex;
            align-items: center;
            padding: 8px 0;
        }
        
        .produit-img {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 4px;
            margin-right: 10px;
        }
        
        .produit-info {
            flex: 1;
        }
    </style>
</head>
<body>
<div class="container">
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <div class="header">
            <h1 class="page-title"><i class="fas fa-truck"></i> Gestion des Fournisseurs</h1>
            <div class="user-info">
                <img src="assets/images/user.png" alt="User">
                <span><?= htmlspecialchars($_SESSION['username']) ?></span>
            </div>
        </div>

        <?php if (!empty($message)): ?>
            <div class="card alert" style="color: red; padding: 10px; margin: 15px 0;">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <!-- Liste des Fournisseurs -->
        <div class="card">
            <h2><i class="fas fa-list"></i> Liste des Fournisseurs</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                    <tr>
                        <th>Fournisseur</th>
                        <th>Coordonnées</th>
                        <th>Produits fournis</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($fournisseurs as $f): 
                        // Récupérer les produits de ce fournisseur
                        $produits = $dbh->prepare("SELECT p.id, p.nom, p.image_path FROM produits p WHERE p.fournisseur_id = ?");
                        $produits->execute([$f['id']]);
                        $produits = $produits->fetchAll();
                    ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($f['nom']) ?></strong><br>
                                <small><?= htmlspecialchars($f['adresse'] ?? '') ?></small>
                            </td>
                            <td>
                                <?php if (!empty($f['email'])): ?>
                                    <i class="fas fa-envelope"></i> <?= htmlspecialchars($f['email']) ?><br>
                                <?php endif; ?>
                                <?php if (!empty($f['telephone'])): ?>
                                    <i class="fas fa-phone"></i> <?= htmlspecialchars($f['telephone']) ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($produits)): ?>
                                    <div class="produits-fournisseur">
                                        <?php foreach ($produits as $p): ?>
                                            <div class="produit-item">
                                                <?php if (!empty($p['image_path'])): ?>
                                                    <img src="/ecommerce-artisanal/<?= htmlspecialchars($p['image_path']) ?>" 
                                                         class="produit-img"
                                                         onerror="this.onerror=null; this.src='data:image/svg+xml;utf8,<svg xmlns=\'http://www.w3.org/2000/svg\' width=\'100\' height=\'100\' viewBox=\'0 0 100 100\'><rect width=\'100\' height=\'100\' fill=\'%23eee\'/><text x=\'50\' y=\'60\' font-family=\'Arial\' font-size=\'14\' text-anchor=\'middle\' fill=\'%23000\'>Image</text></svg>'">
                                                <?php else: ?>
                                                    <div style="width:40px;height:40px;background:#eee;display:flex;align-items:center;justify-content:center;border-radius:4px;">
                                                        <i class="fas fa-image" style="color:#aaa;"></i>
                                                    </div>
                                                <?php endif; ?>
                                                <div class="produit-info">
                                                    <?= htmlspecialchars($p['nom']) ?>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php else: ?>
                                    <em>Aucun produit associé</em>
                                <?php endif; ?>
                            </td>
                            <td class="actions">
                                <a href="modifier_fournisseur.php?id=<?= $f['id'] ?>" class="btn-edit" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="fournisseurs.php?supprimer=<?= $f['id'] ?>" class="btn-delete"
                                   onclick="return confirm('Supprimer ce fournisseur ?')" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Formulaire Ajout -->
        <div class="card">
            <h2><i class="fas fa-plus-circle"></i> Nouveau Fournisseur</h2>
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom du fournisseur</label>
                        <input type="text" name="nom" placeholder="Ex: Matériaux Maroc" required>
                    </div>
                    <div class="form-group">
                        <label>Téléphone</label>
                        <input type="text" name="telephone" placeholder="0612345678" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Adresse complète</label>
                    <textarea name="adresse" rows="3" placeholder="Adresse du fournisseur"></textarea>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="contact@exemple.com">
                    </div>
                    <div class="form-group">
                        <label>Ville</label>
                        <input type="text" name="ville" placeholder="Ville">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" name="ajouter" class="btn-primary">
                        <i class="fas fa-save"></i> Enregistrer le fournisseur
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>