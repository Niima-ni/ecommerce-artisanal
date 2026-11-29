<?php
require_once 'config.php';
verifier_connexion();

// Récupération des données
$clients = $dbh->query("SELECT * FROM clients ORDER BY nom")->fetchAll();
$produits = $dbh->query("SELECT * FROM produits WHERE quantite > 0 ORDER BY nom")->fetchAll();

// Traitement de la commande
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['creer_commande'])) {
    try {
        $dbh->beginTransaction();

        $client_id = $_POST['client_id'];
        $produits_ids = $_POST['produits'];
        $quantites = $_POST['quantites'];
        $total = 0;

        foreach ($produits_ids as $key => $produit_id) {
            $prix = $dbh->query("SELECT prix_unitaire FROM produits WHERE id = $produit_id")->fetch()['prix_unitaire'];
            $total += $prix * $quantites[$key];
        }

        $dbh->query("INSERT INTO commandes (client_id, montant_total) VALUES ($client_id, $total)");
        $commande_id = $dbh->lastInsertId();

        foreach ($produits_ids as $key => $produit_id) {
            $dbh->query("INSERT INTO details_commande (commande_id, produit_id, quantite, prix_unitaire)
                         VALUES ($commande_id, $produit_id, {$quantites[$key]}, 
                         (SELECT prix_unitaire FROM produits WHERE id = $produit_id))");

            $dbh->query("UPDATE produits SET quantite = quantite - {$quantites[$key]} WHERE id = $produit_id");
        }

        $dbh->commit();
        header("Location: commandes.php?success=1");
        exit();
    } catch (Exception $e) {
        $dbh->rollBack();
        die("Erreur : " . $e->getMessage());
    }
}

// Suppression de commande
if (isset($_GET['action']) && $_GET['action'] == 'supprimer' && isset($_GET['id'])) {
    try {
        $dbh->beginTransaction();
        $commande_id = $_GET['id'];

        $details = $dbh->query("SELECT produit_id, quantite FROM details_commande WHERE commande_id = $commande_id")->fetchAll();

        foreach ($details as $detail) {
            $dbh->query("UPDATE produits SET quantite = quantite + {$detail['quantite']} WHERE id = {$detail['produit_id']}");
        }

        $dbh->query("DELETE FROM details_commande WHERE commande_id = $commande_id");
        $dbh->query("DELETE FROM commandes WHERE id = $commande_id");

        $dbh->commit();
        header("Location: commandes.php?success=Commande+supprimée");
        exit();

    } catch (PDOException $e) {
        $dbh->rollBack();
        header("Location: commandes.php?error=" . urlencode($e->getMessage()));
        exit();
    }
}

$commandes = $dbh->query("SELECT c.id, c.date_commande, cl.prenom, cl.nom, c.montant_total 
    FROM commandes c
    JOIN clients cl ON c.client_id = cl.id
    ORDER BY c.date_commande DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commandes - Médin'Art</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>
        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-shopping-cart"></i> Gestion des Commandes</h1>
                <div class="user-info">
                    <img src="assets/images/user.png" alt="User">
                    <span><?= htmlspecialchars($_SESSION['username']) ?></span>
                </div>
            </div>

            <!-- Historique en premier -->
            <div class="card">
                <h2><i class="fas fa-history"></i> Historique</h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Client</th>
                                <th>Montant</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($commandes as $commande): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($commande['date_commande'])) ?></td>
                                <td><?= htmlspecialchars($commande['prenom'].' '.$commande['nom']) ?></td>
                                <td><?= number_format($commande['montant_total'], 2, ',', ' ') ?> MAD</td>
                                <td class="actions">
                                    <a href="generer_facture.php?id=<?= $commande['id'] ?>" class="btn-pdf" title="Générer facture">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                    <a href="#" onclick="confirmSuppression(<?= $commande['id'] ?>)" class="btn-delete" title="Supprimer">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Formulaire de commande en dessous -->
            <div class="form-client">
                <h2><i class="fas fa-plus-circle"></i> Nouvelle Commande</h2>
                <form method="POST" id="commande-form">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Client</label>
                            <select name="client_id" required>
                                <option value="">Sélectionnez un client</option>
                                <?php foreach ($clients as $client): ?>
                                <option value="<?= $client['id'] ?>">
                                    <?= htmlspecialchars($client['prenom'].' '.$client['nom']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <h3><i class="fas fa-box-open"></i> Produits</h3>
                        <div id="produits-container">
                            <div class="form-row produit-row">
                                <div class="form-group" style="flex: 3;">
                                    <select name="produits[]" required class="select-produit">
                                        <option value="">Choisir un produit</option>
                                        <?php foreach ($produits as $produit): ?>
                                        <option value="<?= $produit['id'] ?>" data-prix="<?= $produit['prix_unitaire'] ?>">
                                            <?= htmlspecialchars($produit['nom']) ?> (<?= number_format($produit['prix_unitaire'], 2, ',', ' ') ?> MAD)
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-group" style="flex: 1;">
                                    <input type="number" name="quantites[]" min="1" value="1" required class="input-quantite">
                                </div>
                                <button type="button" onclick="ajouterProduit()" class="btn-add">
                                    <i class="fas fa-plus"></i> Ajouter
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="montant-total">
                        <strong>Total : </strong>
                        <span id="montant-total">0.00</span> MAD
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="creer_commande" class="btn-primary">
                            <i class="fas fa-save"></i> Enregistrer la commande
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function ajouterProduit() {
            const container = document.getElementById('produits-container');
            const newRow = container.firstElementChild.cloneNode(true);
            newRow.querySelector('.select-produit').value = '';
            newRow.querySelector('.input-quantite').value = 1;
            container.appendChild(newRow);
            calculerTotal();
        }

        function calculerTotal() {
            let total = 0;
            const rows = document.querySelectorAll('.produit-row');
            rows.forEach(row => {
                const select = row.querySelector('.select-produit');
                const input = row.querySelector('.input-quantite');
                if (select && select.value && input) {
                    const prix = parseFloat(select.selectedOptions[0].dataset.prix);
                    const quantite = parseInt(input.value) || 0;
                    total += prix * quantite;
                }
            });
            document.getElementById('montant-total').textContent = total.toFixed(2);
        }

        function confirmSuppression(id) {
            if (confirm("Voulez-vous vraiment supprimer cette commande ? Les produits seront restockés.")) {
                window.location = 'commandes.php?action=supprimer&id=' + id;
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            calculerTotal();
            document.getElementById('produits-container').addEventListener('change', function(e) {
                if (e.target.classList.contains('select-produit') || e.target.classList.contains('input-quantite')) {
                    calculerTotal();
                }
            });
            document.getElementById('produits-container').addEventListener('input', function(e) {
                if (e.target.classList.contains('input-quantite')) {
                    calculerTotal();
                }
            });
        });
    </script>
</body>
</html> traitement_produit.php : <?php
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
