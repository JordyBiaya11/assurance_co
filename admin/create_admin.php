<?php
require_once 'config/database.php';

$username = 'admin';
$password = 'admin123';
$nom = 'Jordy Biaya';
$email = 'jordy.biaya@assurance-co.cd';
$role = 'admin';

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

try {
    $pdo->exec("DELETE FROM utilisateurs WHERE username = 'admin'");
    
    $stmt = $pdo->prepare("INSERT INTO utilisateurs (username, password, nom, email, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$username, $hashed_password, $nom, $email, $role]);
    
    echo "<h2 style='color: green;'>✅ Administrateur créé avec succès</h2>";
    echo "<h3>Informations de connexion :</h3>";
    echo "<ul>";
    echo "<li><strong>Nom d'utilisateur :</strong> admin</li>";
    echo "<li><strong>Mot de passe :</strong> admin123</li>";
    echo "<li><strong>Email :</strong> jordy.biaya@assurance-co.cd</li>";
    echo "<li><strong>Nom :</strong> Jordy Biaya</li>";
    echo "</ul>";
    
    echo "<hr>";
    echo "<h3>Vérification du mot de passe</h3>";
    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE username = ?");
    $stmt->execute(['admin']);
    $user = $stmt->fetch();
    
    if($user && password_verify('admin123', $user['password'])) {
        echo "<p style='color: green;'>✅ Le mot de passe 'admin123' est correct et fonctionne</p>";
        echo "<p><a href='login.php' class='btn btn-primary'>Aller à la page de connexion</a></p>";
    } else {
        echo "<p style='color: red;'>❌ Erreur de vérification du mot de passe</p>";
    }
    
} catch(PDOException $e) {
    echo "<p style='color: red;'>❌ Erreur: " . $e->getMessage() . "</p>";
}
?>