<?php
require_once 'config.php';
verifier_connexion();

function ajouterProduit() {
    global $dbh;
    try {
        $dbh->beginTransaction();

        $nom = htmlspecialchars(trim($_POST['nom']));
        if (empty($nom)) {
            throw new Exception("Le nom du produit est obligatoire");
        }

        $description = htmlspecialchars(trim($_POST['description'] ?? ''));
        $categorie_id = intval($_POST['categorie_id']);
        $fournisseur_id = !empty($_POST['fournisseur_id']) ? intval($_POST['fournisseur_id']) : null;
        $quantite = intval($_POST['quantite']);
        $prix_unitaire = floatval($_POST['prix_unitaire']);
        $date_fabrication = $_POST['date_fabrication'] ?? null;

        $image_path = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = $_SERVER['DOCUMENT_ROOT'].'/ecommerce-artisanal/assets/images/produits/';

            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
            $allowed = ['image/jpeg', 'image/png', 'image/gif'];

            if (!in_array($mime, $allowed)) {
                throw new Exception("Format d'image non supporté");
            }

            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $filename = 'prod_'.md5(uniqid()).'.'.$ext;
            $destination = $uploadDir.$filename;

            if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                $image_path = 'assets/images/produits/'.$filename;
            } else {
                throw new Exception("Échec de l'enregistrement de l'image");
            }
        }

        $stmt = $dbh->prepare("INSERT INTO produits 
                              (nom, description, categorie_id, fournisseur_id, 
                               quantite, prix_unitaire, date_fabrication, image_path) 
                              VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $nom, $description, $categorie_id, $fournisseur_id,
            $quantite, $prix_unitaire, $date_fabrication, $image_path
        ]);

        $produit_id = $dbh->lastInsertId();
        $stmt_mvt = $dbh->prepare("INSERT INTO mouvements_stock 
                                  (produit_id, type, quantite) 
                                  VALUES (?, 'ajout', ?)");
        $stmt_mvt->execute([$produit_id, $quantite]);

        $dbh->commit();
        header("Location: produits.php?success=1");
        exit();
    } catch (Exception $e) {
        $dbh->rollBack();
        header("Location: produits.php?error=" . urlencode($e->getMessage()));
        exit();
    }
}

function supprimerProduit() {
    global $dbh;
    
    try {
        $dbh->beginTransaction();
        $id = intval($_GET['id']);

        // 1. Récupérer le chemin de l'image
        $stmt = $dbh->prepare("SELECT image_path FROM produits WHERE id = ?");
        $stmt->execute([$id]);
        $produit = $stmt->fetch();

        if (!$produit) {
            throw new Exception("Produit introuvable");
        }

        // 2. Supprimer d'abord les mouvements de stock associés
        $dbh->prepare("DELETE FROM mouvements_stock WHERE produit_id = ?")->execute([$id]);

        // 3. Supprimer l'image physique
        if (!empty($produit['image_path'])) {
            $cheminAbsolu = $_SERVER['DOCUMENT_ROOT'].'/ecommerce-artisanal/'.$produit['image_path'];
            if (file_exists($cheminAbsolu)) {
                unlink($cheminAbsolu);
            }
        }

        // 4. Supprimer le produit
        $stmt = $dbh->prepare("DELETE FROM produits WHERE id = ?");
        $stmt->execute([$id]);

        if ($stmt->rowCount() === 0) {
            throw new Exception("Aucun produit supprimé");
        }

        $dbh->commit();
        header("Location: produits.php?success=3");
        exit();

    } catch (Exception $e) {
        $dbh->rollBack();
        header("Location: produits.php?error=".urlencode($e->getMessage()));
        exit();
    }
}

// Gestion des actions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'ajouter':
            ajouterProduit();
            break;
        case 'modifier':
            modifierProduit();
            break;
        default:
            header("Location: produits.php?error=Action non valide");
            exit();
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'supprimer' && isset($_GET['id'])) {
    supprimerProduit();
} else {
    header("Location: produits.php");
    exit();
}