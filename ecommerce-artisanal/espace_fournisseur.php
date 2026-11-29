<?php
require_once 'config.php';
verifier_connexion_fournisseur();

$fournisseur_id = $_SESSION['fournisseur_id'];

$commandes = $dbh->prepare("
    SELECT cf.*, p.nom AS produit_nom 
    FROM commandes_fournisseurs cf
    JOIN produits p ON cf.produit_id = p.id
    WHERE cf.fournisseur_id = ?
    ORDER BY cf.date_commande DESC
");
$commandes->execute([$fournisseur_id]);
?>

<h2>Bienvenue <?= htmlspecialchars($_SESSION['fournisseur_nom']) ?></h2>

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Produit</th>
            <th>Quantité</th>
            <th>Date</th>
            <th>Statut</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($commandes as $c): ?>
        <tr>
            <td><?= htmlspecialchars($c['produit_nom']) ?></td>
            <td><?= $c['quantite'] ?></td>
            <td><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
            <td><?= htmlspecialchars($c['statut']) ?></td>
            <td>
                <?php if ($c['statut'] === 'en attente'): ?>
                <form method="POST" action="traiter_commande_fournisseur.php">
                    <input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <select name="statut">
                        <option value="en cours">En cours</option>
                        <option value="livrée">Livrée</option>
                    </select>
                    <button type="submit">Mettre à jour</button>
                </form>
                <?php else: ?>
                    -
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
