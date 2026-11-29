<?php
require_once 'config.php';
verifier_connexion_fournisseur();

$id = $_POST['id'];
$statut = $_POST['statut'];

$stmt = $dbh->prepare("UPDATE commandes_fournisseurs SET statut = ? WHERE id = ? AND fournisseur_id = ?");
$stmt->execute([$statut, $id, $_SESSION['fournisseur_id']]);

header('Location: espace_fournisseur.php');
exit;
