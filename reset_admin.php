<?php
require_once 'config/database.php';

$username = 'admin';
$password = 'admin123';
$nom = 'Jordy Biaya';
$email = 'admin@assurance-co.cd';

$hashed = password_hash($password, PASSWORD_DEFAULT);

try {
    $pdo->exec("DELETE FROM utilisateurs WHERE username = 'admin'");
    
    $stmt = $pdo->prepare("INSERT INTO utilisateurs (username, password, nom, email, role) VALUES (?, ?, ?, ?, 'admin')");
    $stmt->execute([$username, $hashed, $nom, $email]);
    
    echo "<h2 style='color: green;'>✅ Administrateur cree avec succes</h2>";
    echo "<h3>Informations de connexion :</h3>";
    echo "<ul>";
    echo "<li><strong>Nom d'utilisateur :</strong> admin</li>";
    echo "<li><strong>Mot de passe :</strong> admin123</li>";
    echo "<li><strong>Email :</strong> admin@assurance-co.cd</li>";
    echo "</ul>";
    echo "<p><a href='login.php' style='display: inline-block; background: #1a5276; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Aller a la page de connexion</a></p>";
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
}
?>