<?php
require_once 'config.php';
verifier_connexion();

$id = intval($_GET['id']);

// Récupération du produit
$produit = $dbh->query("SELECT * FROM produits WHERE id = $id")->fetch();
if (!$produit) die("Produit introuvable !");

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $description = $_POST['description'];
    $categorie_id = $_POST['categorie_id'];
    $quantite = $_POST['quantite'];
    $prix_unitaire = $_POST['prix_unitaire'];
    $date_fabrication = $_POST['date_fabrication'];

    $stmt = $dbh->prepare("UPDATE produits SET nom=?, description=?, categorie_id=?, quantite=?, prix_unitaire=?, date_fabrication=? WHERE id=?");
    $stmt->execute([$nom, $description, $categorie_id, $quantite, $prix_unitaire, $date_fabrication, $id]);

    header("Location: produits.php?success=1");
    exit;
}

$categories = $dbh->query("SELECT * FROM categories")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un produit</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
<div class="container">
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <div class="header">
            <h1><i class="fas fa-box"></i> Modifier un produit</h1>
            <div class="user-info">
                <img src="assets/images/user.png" alt="User">
                <span><?= htmlspecialchars($_SESSION['username']) ?></span>
            </div>
        </div>

        <div class="form-client">
            <h2>Modifier le produit</h2>
            
            <form method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <label>Nom du produit</label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($produit['nom']) ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Catégorie</label>
                        <select name="categorie_id" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $produit['categorie_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['nom']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Quantité</label>
                        <input type="number" name="quantite" value="<?= $produit['quantite'] ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Prix unitaire (MAD)</label>
                        <input type="number" step="0.01" name="prix_unitaire" value="<?= $produit['prix_unitaire'] ?>" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label>Date de fabrication</label>
                        <input type="date" name="date_fabrication" value="<?= $produit['date_fabrication'] ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="3"><?= htmlspecialchars($produit['description']) ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Enregistrer</button>
                    <a href="produits.php" class="btn-secondary"><i class="fas fa-times"></i> Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>