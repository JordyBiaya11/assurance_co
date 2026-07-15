<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

$message = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $adresse = trim($_POST['adresse']);
    $ville = trim($_POST['ville']);
    $province = trim($_POST['province']);
    $date_naissance = $_POST['date_naissance'];
    $password_generated = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8);
    
    try {
        $pdo->beginTransaction();
        
        $hashed = password_hash($password_generated, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (username, password, nom, email, telephone, role) VALUES (?, ?, ?, ?, ?, 'client')");
        $stmt->execute([$email, $hashed, $nom, $email, $telephone]);
        $user_id = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("INSERT INTO clients (utilisateur_id, adresse, ville, province, date_naissance) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $adresse, $ville, $province, $date_naissance]);
        
        $pdo->commit();
        $message = "Client ajoute. Mot de passe: <strong>$password_generated</strong> (a communiquer au client)";
    } catch(PDOException $e) {
        $pdo->rollBack();
        $error = "Erreur: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un client - Assurance_CO</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="logo-container">
            <div class="logo"><img src="../icons8-voiture-100.png" alt="Logo"></div>
            <div class="site-title">Assurance_CO - Admin</div>
        </div>
        <nav>
            <a href="index.php">Dashboard</a>
            <a href="clients.php" class="active">Clients</a>
            <a href="contrats.php">Contrats</a>
            <a href="paiements.php">Paiements</a>
            <a href="sinistres.php">Sinistres</a>
            
            <a href="../logout.php">Deconnexion</a>
        </nav>
    </header>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Ajouter un client</h2>
                <a href="clients.php" class="btn btn-primary btn-sm">Retour</a>
            </div>
            <?php if($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="grid-2">
                    <div class="form-group">
                        <label>Nom complet *</label>
                        <input type="text" name="nom" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Email *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Telephone *</label>
                        <input type="text" name="telephone" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Date de naissance</label>
                        <input type="date" name="date_naissance" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Adresse</label>
                        <input type="text" name="adresse" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Ville</label>
                        <input type="text" name="ville" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Province</label>
                        <input type="text" name="province" class="form-control" placeholder="Kinshasa, Haut-Katanga...">
                    </div>
                </div>
                <div class="alert alert-info">
                    <strong>Note:</strong> Un mot de passe sera genere automatiquement et affiche apres validation.
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%; padding:12px;">Ajouter le client</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Assurance_CO</p>
    </footer>

  
</body>
</html>