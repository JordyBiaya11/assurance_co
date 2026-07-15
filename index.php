<?php
session_start();
require_once 'config/database.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assurance_CO - Assurance automobile en RDC</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="logo-container">
            <div class="logo">
                <img src="icons8-voiture-100.png" alt="Logo">
            </div>
            <div class="site-title">Assurance_CO</div>
        </div>
        <nav>
            <a href="index.php" class="active">Accueil</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="admin/index.php">Dashboard</a>
                <?php else: ?>
                    <a href="client/index.php">Mon espace</a>
                <?php endif; ?>
                
                <a href="logout.php">Deconnexion</a>
            <?php else: ?>
               
                <a href="login.php">Connexion</a>
            <?php endif; ?>
        </nav>
    </header>

    <div class="container">
        <div class="card" style="text-align: center; padding: 40px;">
            <h1 style="color: var(--blue-dark); font-size: 32px;">Assurance_CO</h1>
            <p style="font-size: 18px; color: var(--text-secondary); margin: 15px 0;">
                Protegez votre vehicule en Republique Democratique du Congo
            </p>
            <?php if(!isset($_SESSION['user_id'])): ?>
                <a href="login.php" class="btn btn-primary" style="padding: 12px 40px;">Se connecter</a>
            <?php endif; ?>
        </div>

        <div class="grid-4">
            <div class="stat-card">
                <div class="number">✓</div>
                <div class="label">Protection complete</div>
            </div>
            <div class="stat-card">
                <div class="number">FC</div>
                <div class="label">Paiement en Francs</div>
            </div>
            <div class="stat-card">
                <div class="number">24/7</div>
                <div class="label">Assistance</div>
            </div>
            <div class="stat-card">
                <div class="number">🇨🇩</div>
                <div class="label">100% Congolais</div>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Assurance_CO - Tous droits reserves</p>
        <p style="font-size: 13px;">Republique Democratique du Congo</p>
    </footer>

 
    </script>
</body>
</html>