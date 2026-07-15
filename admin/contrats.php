<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

$contrats = $pdo->query("
    SELECT c.*, u.nom as client_nom, v.marque, v.modele, v.immatriculation 
    FROM contrats c 
    JOIN clients cl ON c.client_id = cl.id 
    JOIN utilisateurs u ON cl.utilisateur_id = u.id 
    JOIN vehicules v ON c.vehicule_id = v.id 
    ORDER BY c.date_debut DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contrats - Assurance_CO</title>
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
            <a href="clients.php">Clients</a>
            <a href="contrats.php" class="active">Contrats</a>
            <a href="paiements.php">Paiements</a>
            <a href="sinistres.php">Sinistres</a>
          
            <a href="../logout.php">Deconnexion</a>
        </nav>
    </header>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Contrats</h2>
                <a href="ajouter_contrat.php" class="btn btn-primary">Nouveau contrat</a>
            </div>
            <?php if(empty($contrats)): ?>
                <div class="alert alert-info">Aucun contrat</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Vehicule</th>
                            <th>Immatriculation</th>
                            <th>Type</th>
                            <th>Prime</th>
                            <th>Debut</th>
                            <th>Fin</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($contrats as $c): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($c['client_nom']); ?></td>
                            <td><?php echo htmlspecialchars($c['marque'] . ' ' . $c['modele']); ?></td>
                            <td><?php echo htmlspecialchars($c['immatriculation']); ?></td>
                            <td><?php echo str_replace('_', ' ', $c['type_assurance']); ?></td>
                            <td><?php echo number_format($c['prime_mensuelle'], 0, ',', ' ') . ' FC'; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($c['date_debut'])); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($c['date_fin'])); ?></td>
                            <td><span class="badge badge-success"><?php echo $c['statut']; ?></span></td>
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