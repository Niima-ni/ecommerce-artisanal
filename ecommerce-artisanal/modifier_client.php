<?php
require_once 'config.php';
verifier_connexion();

// Vérifier si l'ID du client est passé
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("ID client invalide");
}

$id = intval($_GET['id']);

// Récupérer les infos du client
$stmt = $dbh->prepare("SELECT * FROM clients WHERE id = ?");
$stmt->execute([$id]);
$client = $stmt->fetch();

if (!$client) {
    die("Client introuvable");
}

// Traitement du formulaire de modification
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $prenom = $_POST['prenom'];
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $telephone = $_POST['telephone'];
    $adresse = $_POST['adresse'];
    $points = isset($_POST['points_fidelite']) ? intval($_POST['points_fidelite']) : 0;

    $stmt = $dbh->prepare("UPDATE clients SET prenom = ?, nom = ?, email = ?, telephone = ?, adresse = ?, points_fidelite = ? WHERE id = ?");
    $stmt->execute([$prenom, $nom, $email, $telephone, $adresse, $points, $id]);

    header("Location: clients.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Client</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

</head>
<body>
    <div class="container">
        <?php include 'includes/sidebar.php'; ?>

        <div class="main-content">
            <div class="header">
                <h1><i class="fas fa-user-edit"></i> Modifier Client</h1>
            </div>

            <div class="card">
                <form method="POST" class="form-client">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Prénom</label>
                            <input type="text" name="prenom" value="<?= htmlspecialchars($client['prenom']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Nom</label>
                            <input type="text" name="nom" value="<?= htmlspecialchars($client['nom']) ?>" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($client['email']) ?>">
                        </div>
                        <div class="form-group">
                            <label>Téléphone</label>
                            <input type="text" name="telephone" value="<?= htmlspecialchars($client['telephone']) ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Adresse</label>
                        <input type="text" name="adresse" value="<?= htmlspecialchars($client['adresse'] ?? '') ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Points de fidélité</label>
                        <input type="number" name="points_fidelite" value="<?= htmlspecialchars($client['points_fidelite']) ?>" min="0">
                    </div>

                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> Enregistrer les modifications
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
