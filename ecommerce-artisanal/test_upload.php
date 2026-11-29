<?php
// Activer l'affichage des erreurs
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Chemin du dossier d'upload (adaptez-le selon votre structure)
$uploadDir = __DIR__.'/assets/images/produits/';

echo "<h2>Test d'upload et permissions</h2>";

// Test 1: Vérification du dossier
if (!file_exists($uploadDir)) {
    echo "<p style='color:red'>Le dossier $uploadDir n'existe pas</p>";
    echo "<p>Créez-le manuellement :</p>";
    echo "<code>mkdir -p $uploadDir</code>";
} else {
    echo "<p style='color:green'>Le dossier existe bien</p>";
    
    // Test 2: Permissions d'écriture
    $testFile = $uploadDir.'test_permissions.txt';
    if (file_put_contents($testFile, 'Test d\'écriture')) {
        echo "<p style='color:green'>Permissions OK - Le serveur peut écrire dans le dossier</p>";
        unlink($testFile); // Supprime le fichier test
    } else {
        echo "<p style='color:red'>Échec d'écriture - Vérifiez les permissions du dossier</p>";
    }
}

// Test 3: Formulaire d'upload test
?>
<h3>Test d'upload réel</h3>
<form action="" method="post" enctype="multipart/form-data">
    <input type="file" name="test_file">
    <input type="submit" value="Tester l'upload">
</form>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['test_file'])) {
    $file = $_FILES['test_file'];
    
    if ($file['error'] === UPLOAD_ERR_OK) {
        $destination = $uploadDir . basename($file['name']);
        
        if (move_uploaded_file($file['tmp_name'], $destination)) {
            echo "<p style='color:green'>Upload réussi! Fichier enregistré sous: $destination</p>";
            echo "<p>Taille: ".filesize($destination)." octets</p>";
            unlink($destination); // Nettoie après le test
        } else {
            echo "<p style='color:red'>Échec du déplacement du fichier</p>";
            echo "<p>Erreur: ".error_get_last()['message']."</p>";
        }
    } else {
        echo "<p style='color:red'>Erreur d'upload (code ".$file['error'].")</p>";
    }
}