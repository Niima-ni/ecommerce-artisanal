<?php
require_once 'config.php';
verifier_connexion();

// Traitement du formulaire d'ajout de client
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajouter'])) {
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $adresse = $_POST['adresse'];
    $points = isset($_POST['points_fidelite']) ? intval($_POST['points_fidelite']) : 0;

    $stmt = $dbh->prepare("INSERT INTO clients (prenom, nom, email, telephone, adresse, points_fidelite) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$prenom, $nom, $email, $telephone, $adresse, $points]);
}

// Suppression d'un client
if (isset($_GET['supprimer'])) {
    $id = intval($_GET['supprimer']);
    $dbh->query("DELETE FROM clients WHERE id = $id");
    header("Location: clients.php");
    exit();
}

// Récupération des clients
$clients = $dbh->query("SELECT * FROM clients ORDER BY nom, prenom")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clients - Médin'Art</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        /* Styles spécifiques à clients.php */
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
        
        .client-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #600000;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-users"></i> Gestion des Clients</h1>
                <div class="user-info">
                    <img src="assets/images/user.png" alt="User">
                    <span><?= htmlspecialchars($_SESSION['username']) ?></span>
                </div>
            </div>

            <!-- Section Liste des clients en HAUT -->
            <div class="card">
                <h2><i class="fas fa-list"></i> Liste des Clients</h2>
                
                <div class="search-container">
                    <form method="GET" action="clients.php" style="display: flex; width: 100%;">
                        <input type="text" name="search" placeholder="Rechercher un client...">
                        <button type="submit"><i class="fas fa-search"></i> Rechercher</button>
                    </form>
                </div>
                
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Client</th>
                                <th>Contact</th>
                                <th>Adresse</th>
                                <th>Points</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clients as $client): ?>
                            <tr>
                                <td>
                                    <div style="display: flex; align-items: center;">
                                        <div class="client-avatar">
                                            <?= strtoupper(substr($client['prenom'], 0, 1)) . strtoupper(substr($client['nom'], 0, 1)) ?>
                                        </div>
                                        <div>
                                            <strong><?= htmlspecialchars($client['prenom'] . ' ' . htmlspecialchars($client['nom'])) ?></strong>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if (!empty($client['email'])): ?>
                                        <i class="fas fa-envelope"></i> <?= htmlspecialchars($client['email']) ?><br>
                                    <?php endif; ?>
                                    <?php if (!empty($client['telephone'])): ?>
                                        <i class="fas fa-phone"></i> <?= htmlspecialchars($client['telephone']) ?>
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($client['adresse'] ?? 'Non renseignée') ?></td>
                                <td><?= $client['points_fidelite'] ?? 0 ?></td>
                                <td class="actions">
                                    <a href="modifier_client.php?id=<?= $client['id'] ?>" class="btn-edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="clients.php?supprimer=<?= $client['id'] ?>" 
                                       class="btn-delete"
                                       onclick="return confirm('Supprimer ce client ?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Section Nouveau Client en BAS -->
            <div class="form-client">
                <h2><i class="fas fa-user-plus"></i> Nouveau Client</h2>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Prénom</label>
                            <input type="text" name="prenom" placeholder="Ex: Fatima" required>
                        </div>
                        <div class="form-group">
                            <label>Nom</label>
                            <input type="text" name="nom" placeholder="Ex: El Amrani" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" placeholder="email@exemple.com">
                        </div>
                        <div class="form-group">
                            <label>Téléphone</label>
                            <input type="text" name="telephone" placeholder="0612345678" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Adresse</label>
                        <input type="text" name="adresse" placeholder="Adresse complète du client" required>
                    </div>

                    <div class="form-group">
                        <label>Points de fidélité (optionnel)</label>
                        <input type="number" name="points_fidelite" min="0" value="0">
                    </div>
                    
                    <button type="submit" name="ajouter" class="btn-primary">
                        <i class="fas fa-save"></i> Enregistrer
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>