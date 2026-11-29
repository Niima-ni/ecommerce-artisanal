<?php
require_once 'config.php';
verifier_connexion();

// Récupérer les commandes de réapprovisionnement envoyées aux fournisseurs
$commandes = $dbh->query("
    SELECT cf.*, f.nom AS fournisseur_nom, p.nom AS produit_nom
    FROM commandes_fournisseurs cf
    JOIN fournisseurs f ON cf.fournisseur_id = f.id
    JOIN produits p ON cf.produit_id = p.id
    ORDER BY cf.date_commande DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suivi des commandes fournisseurs</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-weight: bold;
            font-size: 0.9em;
            color: white;
        }
        .badge-warning { background-color: #f0ad4e; }
        .badge-primary { background-color: #007bff; }
        .badge-success { background-color: #28a745; }
        .badge-secondary { background-color: #6c757d; }
    </style>
</head>
<body>
<div class="container">
    <?php include 'includes/sidebar.php'; ?>

    <div class="main-content">
        <div class="header">
            <h1><i class="fas fa-truck"></i> Suivi des commandes fournisseurs</h1>
            <div class="user-info">
                <img src="assets/images/user.png" alt="User">
                <span><?= htmlspecialchars($_SESSION['username']) ?></span>
            </div>
        </div>

        <div class="card">
            <h2><i class="fas fa-list"></i> Commandes envoyées</h2>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Fournisseur</th>
                            <th>Quantité</th>
                            <th>Date</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($commandes as $cmd): ?>
                        <tr>
                            <td><?= htmlspecialchars($cmd['produit_nom']) ?></td>
                            <td><?= htmlspecialchars($cmd['fournisseur_nom']) ?></td>
                            <td><?= $cmd['quantite'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($cmd['date_commande'])) ?></td>
                            <td>
                                <?php
                                    $statut = strtolower(trim($cmd['statut']));
                                    $class = 'badge ';

                                    switch ($statut) {
                                        case 'en attente': $class .= 'badge-warning'; break;
                                        case 'en cours':   $class .= 'badge-primary'; break;
                                        case 'livrée':     $class .= 'badge-success'; break;
                                        default:           $class .= 'badge-secondary'; break;
                                    }
                                ?>
                                <span class="<?= $class ?>"><?= ucfirst($statut) ?></span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (count($commandes) === 0): ?>
                        <tr><td colspan="5">Aucune commande fournisseur trouvée.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
