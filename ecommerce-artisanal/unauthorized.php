<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accès non autorisé</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; }
        .container { max-width: 600px; margin: 0 auto; }
        .alert { color: #721c24; background-color: #f8d7da; padding: 20px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="alert">
            <h1><i class="fas fa-ban"></i> Accès non autorisé</h1>
            <p>Vous n'avez pas les permissions nécessaires pour accéder à cette page.</p>
            <a href="dashboard.php">Retour à l'accueil</a>
        </div>
    </div>
</body>
</html>