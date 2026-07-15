<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

$stats = [
    'clients' => $pdo->query("SELECT COUNT(*) FROM clients")->fetchColumn(),
    'contrats' => $pdo->query("SELECT COUNT(*) FROM contrats WHERE statut = 'actif'")->fetchColumn(),
    'paiements' => $pdo->query("SELECT COUNT(*) FROM paiements")->fetchColumn(),
    'sinistres' => $pdo->query("SELECT COUNT(*) FROM sinistres WHERE statut != 'rejete'")->fetchColumn()
];

$recent = $pdo->query("
    SELECT c.*, u.nom as client_nom, v.marque, v.modele 
    FROM contrats c 
    JOIN clients cl ON c.client_id = cl.id 
    JOIN utilisateurs u ON cl.utilisateur_id = u.id 
    JOIN vehicules v ON c.vehicule_id = v.id 
    ORDER BY c.date_debut DESC LIMIT 5
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Assurance_CO</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="logo-container">
            <div class="logo"><img src="../icons8-voiture-100.png" alt="Logo"></div>
            <div class="site-title">Assurance_CO - Admin</div>
        </div>
        <nav>
            <a href="index.php" class="active">Dashboard</a>
            <a href="clients.php">Clients</a>
            <a href="contrats.php">Contrats</a>
            <a href="paiements.php">Paiements</a>
            <a href="sinistres.php">Sinistres</a>
            <a href="../logout.php">Deconnexion</a>
        </nav>
    </header>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Dashboard</h2>
                <span>Bienvenue, <?php echo $_SESSION['nom']; ?></span>
            </div>
            <div class="grid-4">
                <div class="stat-card">
                    <div class="number"><?php echo $stats['clients']; ?></div>
                    <div class="label">Clients</div>
                </div>
                <div class="stat-card">
                    <div class="number"><?php echo $stats['contrats']; ?></div>
                    <div class="label">Contrats actifs</div>
                </div>
                <div class="stat-card">
                    <div class="number"><?php echo $stats['paiements']; ?></div>
                    <div class="label">Paiements</div>
                </div>
                <div class="stat-card">
                    <div class="number"><?php echo $stats['sinistres']; ?></div>
                    <div class="label">Sinistres</div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Derniers contrats</h2>
                <a href="contrats.php" class="btn btn-primary btn-sm">Voir tous</a>
            </div>
            <?php if(empty($recent)): ?>
                <div class="alert alert-info">Aucun contrat</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr><th>Client</th><th>Vehicule</th><th>Type</th><th>Prime</th><th>Statut</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent as $r): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r['client_nom']); ?></td>
                            <td><?php echo htmlspecialchars($r['marque'] . ' ' . $r['modele']); ?></td>
                            <td><?php echo str_replace('_', ' ', $r['type_assurance']); ?></td>
                            <td><?php echo number_format($r['prime_mensuelle'], 0, ',', ' ') . ' FC'; ?></td>
                            <td><span class="badge badge-success"><?php echo $r['statut']; ?></span></td>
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