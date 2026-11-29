<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $mdp = $_POST['mot_de_passe'];

    $stmt = $dbh->prepare("SELECT * FROM fournisseurs WHERE email = ?");
    $stmt->execute([$email]);
    $fournisseur = $stmt->fetch();


var_dump($fournisseur); // voir ce qu'on récupère
exit;




    if ($fournisseur && password_verify($mdp, $fournisseur['mot_de_passe'])) {
        $_SESSION['fournisseur_id'] = $fournisseur['id'];
        $_SESSION['fournisseur_nom'] = $fournisseur['nom'];
        header('Location: espace_fournisseur.php');
        exit;
    } else {
        $erreur = "Identifiants invalides.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Fournisseur</title>
</head>
<body>
    <h2>Connexion Fournisseur</h2>
    <?php if (isset($erreur)) echo "<p style='color:red'>$erreur</p>"; ?>

    <form method="POST">
        <label>Email :</label>
        <input type="email" name="email" required>
        <label>Mot de passe :</label>
        <input type="password" name="mot_de_passe" required>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>
