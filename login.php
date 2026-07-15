<?php
session_start();
require_once 'config/database.php';

if(isset($_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['role'] == 'admin' ? 'admin/index.php' : 'client/index.php'));
    exit();
}

$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        
        if($user) {
            if(password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['nom'] = $user['nom'];
                
                if($user['role'] == 'admin') {
                    header('Location: admin/index.php');
                } else {
                    header('Location: client/index.php');
                }
                exit();
            } else {
                $error = 'Mot de passe incorrect';
            }
        } else {
            $error = 'Utilisateur non trouve';
        }
    } catch(PDOException $e) {
        $error = 'Erreur: ' . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Assurance_CO</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="auth-container">
        <div style="text-align: center; margin-bottom: 20px;">
            <img src="icons8-voiture-100.png" alt="Logo" style="width: 70px;">
            <h2>Assurance_CO</h2>
            <p style="color: var(--text-secondary);">Votre assurance automobile en RDC</p>
        </div>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="form-group">
                <label>Nom d'utilisateur ou Email</label>
                <input type="text" name="username" class="form-control" required placeholder="admin ou admin@assurance-co.cd">
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control" required placeholder="admin123">
            </div>
            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
        
        <div style="margin-top: 20px; padding: 15px; background: var(--bg-primary); border-radius: 8px; text-align: center;">
            <p><strong>Admin:</strong> admin / admin123</p>
            <p style="font-size: 13px; color: var(--text-secondary);">Les clients sont crees par l'administrateur</p>
        </div>
    </div>
</body>
</html>