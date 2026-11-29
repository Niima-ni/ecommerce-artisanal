<?php
require_once 'config.php';
verifier_connexion();

// Récupérer le fournisseur à modifier
$id = $_GET['id'];
$fournisseur = $dbh->query("SELECT * FROM fournisseurs WHERE id = $id")->fetch();

if (!$fournisseur) {
    header("Location: fournisseurs.php");
    exit();
}

// Traitement du formulaire de modification
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $adresse = $_POST['adresse'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    
    $stmt = $dbh->prepare("
        UPDATE fournisseurs SET
            nom = ?,
            adresse = ?,
            email = ?,
            telephone = ?
        WHERE id = ?
    ");
    $stmt->execute([$nom, $adresse, $email, $telephone, $id]);
    
    header("Location: fournisseurs.php?success=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Fournisseur - Médin'Art</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .form-container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #555;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }
        .btn-submit {
            background: #6C63FF;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        .btn-submit:hover {
            background: #5a52d6;
        }
        .btn-cancel {
            display: inline-block;
            margin-left: 15px;
            color: #6C63FF;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>
        
        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-truck"></i> Modifier Fournisseur</h1>
                <div class="user-info">
                    <img src="assets/images/user.png" alt="User">
                    <span><?= htmlspecialchars($_SESSION['username']) ?></span>
                </div>
            </div>

            <div class="form-container">
                <form method="POST">
                    <div class="form-group">
                        <label>Nom du fournisseur</label>
                        <input type="text" name="nom" value="<?= htmlspecialchars($fournisseur['nom']) ?>" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Adresse</label>
                        <textarea name="adresse" rows="3"><?= htmlspecialchars($fournisseur['adresse']) ?></textarea>
                    </div>
                    
                    <div class="form-row" style="display: flex; gap: 20px; margin-bottom: 15px;">
                        <div class="form-group" style="flex: 1;">
                            <label>Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($fournisseur['email']) ?>">
                        </div>
                        <div class="form-group" style="flex: 1;">
                            <label>Téléphone</label>
                            <input type="text" name="telephone" value="<?= htmlspecialchars($fournisseur['telephone']) ?>" required>
                        </div>
                    </div>
                    
                    <div style="margin-top: 25px;">
                        <button type="submit" class="btn-submit">
                            <i class="fas fa-save"></i> Enregistrer les modifications
                        </button>
                        <a href="fournisseurs.php" class="btn-cancel">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Confirmation avant abandon des modifications
        document.querySelector('form').addEventListener('input', function() {
            window.onbeforeunload = function() {
                return 'Vous avez des modifications non enregistrées. Voulez-vous vraiment quitter ?';
            };
        });
        
        document.querySelector('button[type="submit"]').addEventListener('click', function() {
            window.onbeforeunload = null;
        });
    </script>
</body>
</html>