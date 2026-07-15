<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header('Location: ../login.php');
    exit();
}

$client = $pdo->prepare("SELECT id FROM clients WHERE utilisateur_id = ?");
$client->execute([$_SESSION['user_id']]);
$client_id = $client->fetchColumn();

$paiements = $pdo->prepare("
    SELECT p.*, v.marque, v.modele, v.immatriculation 
    FROM paiements p 
    JOIN contrats c ON p.contrat_id = c.id 
    JOIN vehicules v ON c.vehicule_id = v.id 
    WHERE c.client_id = ?
    ORDER BY p.date_paiement DESC
");
$paiements->execute([$client_id]);
$paiements = $paiements->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes paiements - Assurance_CO</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="logo-container">
            <div class="logo"><img src="../icons8-voiture-100.png" alt="Logo"></div>
            <div class="site-title">Assurance_CO</div>
        </div>
        <nav>
            <a href="index.php">Mon espace</a>
            <a href="contrat.php">Mes contrats</a>
            <a href="paiement.php" class="active">Mes paiements</a>
            <a href="sinistre.php">Mes sinistres</a>
            
            <a href="../logout.php">Deconnexion</a>
        </nav>
    </header>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Mes paiements</h2>
            </div>
            <?php if(empty($paiements)): ?>
                <div class="alert alert-info">Aucun paiement enregistre.</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Vehicule</th>
                            <th>Montant</th>
                            <th>Date</th>
                            <th>Methode</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($paiements as $p): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($p['marque'] . ' ' . $p['modele']); ?></td>
                            <td><?php echo number_format($p['montant'], 0, ',', ' ') . ' FC'; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($p['date_paiement'])); ?></td>
                            <td><?php echo str_replace('_', ' ', $p['methode']); ?></td>
                            <td><span class="badge badge-success"><?php echo $p['statut']; ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Assurance_CO</p>
    </footer>

   
</body>
</html>