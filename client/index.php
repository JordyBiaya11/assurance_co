<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'client') {
    header('Location: ../login.php');
    exit();
}

$client = $pdo->prepare("
    SELECT c.*, u.nom, u.email, u.telephone, u.date_creation 
    FROM clients c 
    JOIN utilisateurs u ON c.utilisateur_id = u.id 
    WHERE u.id = ?
");
$client->execute([$_SESSION['user_id']]);
$client = $client->fetch();

$vehicules = $pdo->prepare("SELECT * FROM vehicules WHERE client_id = ?");
$vehicules->execute([$client['id']]);
$vehicules = $vehicules->fetchAll();

$contrats = $pdo->prepare("
    SELECT c.*, v.marque, v.modele, v.immatriculation 
    FROM contrats c 
    JOIN vehicules v ON c.vehicule_id = v.id 
    WHERE c.client_id = ? AND c.statut = 'actif'
");
$contrats->execute([$client['id']]);
$contrats = $contrats->fetchAll();

$sinistres = $pdo->prepare("
    SELECT s.*, v.marque, v.modele, v.immatriculation 
    FROM sinistres s 
    JOIN contrats c ON s.contrat_id = c.id 
    JOIN vehicules v ON c.vehicule_id = v.id 
    WHERE c.client_id = ?
    ORDER BY s.date_sinistre DESC LIMIT 5
");
$sinistres->execute([$client['id']]);
$sinistres = $sinistres->fetchAll();

$total_paiements = $pdo->prepare("
    SELECT SUM(montant) as total 
    FROM paiements p 
    JOIN contrats c ON p.contrat_id = c.id 
    WHERE c.client_id = ?
");
$total_paiements->execute([$client['id']]);
$total_paiements = $total_paiements->fetchColumn();

$message_success = '';
if(isset($_GET['success'])) {
    $message_success = htmlspecialchars($_GET['success']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon espace - Assurance_CO</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .profile-section {
            display: flex;
            gap: 30px;
            align-items: flex-start;
            flex-wrap: wrap;
        }
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: var(--blue-gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            color: white;
            font-weight: bold;
            border: 4px solid var(--blue-light);
            flex-shrink: 0;
        }
        .profile-info {
            flex: 1;
        }
        .profile-info p {
            margin: 6px 0;
        }
        .profile-info h3 {
            color: var(--blue-dark);
            margin-bottom: 8px;
        }
        @media (max-width: 768px) {
            .profile-section {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="logo-container">
            <div class="logo">
                <img src="../icons8-voiture-100.png" alt="Logo Assurance_CO">
            </div>
            <div class="site-title">Assurance_CO</div>
        </div>
        <nav>
            <a href="index.php" class="active">Mon espace</a>
            <a href="contrat.php">Mes contrats</a>
            <a href="paiement.php">Mes paiements</a>
            <a href="sinistre.php">Mes sinistres</a>
            
            <a href="../logout.php">Deconnexion</a>
        </nav>
    </header>

    <div class="container">
        <?php if($message_success): ?>
            <div class="alert alert-success"><?php echo $message_success; ?></div>
        <?php endif; ?>

        <div class="section-card">
            <div class="section-header">
                <h2>Mon profil</h2>
            </div>
            <div class="profile-section">
                <div class="profile-avatar">
                    <?php 
                    $firstLetter = strtoupper(substr($client['nom'], 0, 1));
                    echo $firstLetter;
                    ?>
                </div>
                <div class="profile-info">
                    <h3><?php echo htmlspecialchars($client['nom']); ?></h3>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($client['email']); ?></p>
                    <p><strong>Telephone:</strong> <?php echo htmlspecialchars($client['telephone']); ?></p>
                    <p><strong>Adresse:</strong> <?php echo htmlspecialchars($client['adresse']); ?></p>
                    <p><strong>Ville:</strong> <?php echo htmlspecialchars($client['ville'] . ', ' . $client['province']); ?></p>
                    <p><strong>Membre depuis:</strong> <?php echo date('d/m/Y', strtotime($client['date_creation'])); ?></p>
                </div>
            </div>
        </div>

        <div class="dashboard-grid" style="margin-top: 20px;">
            <div class="dashboard-card" style="text-align: center;">
                <div class="card-number"><?php echo count($vehicules); ?></div>
                <div class="card-label">Vehicules assures</div>
            </div>
            <div class="dashboard-card" style="text-align: center;">
                <div class="card-number"><?php echo count($contrats); ?></div>
                <div class="card-label">Contrats actifs</div>
            </div>
            <div class="dashboard-card" style="text-align: center;">
                <div class="card-number"><?php echo number_format($total_paiements ?? 0, 0, ',', ' ') . ' FC'; ?></div>
                <div class="card-label">Total paye</div>
            </div>
            <div class="dashboard-card" style="text-align: center;">
                <div class="card-number"><?php echo count($sinistres); ?></div>
                <div class="card-label">Sinistres declares</div>
            </div>
        </div>

        <?php if(!empty($sinistres)): ?>
        <div class="section-card" style="margin-top: 20px;">
            <div class="section-header">
                <h2>Mes derniers sinistres</h2>
                <a href="sinistre.php" class="btn btn-primary">Voir tous</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Vehicule</th>
                        <th>Date</th>
                        <th>Lieu</th>
                        <th>Montant estime</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($sinistres as $sinistre): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($sinistre['marque'] . ' ' . $sinistre['modele']); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($sinistre['date_sinistre'])); ?></td>
                        <td><?php echo htmlspecialchars($sinistre['lieu']); ?></td>
                        <td><?php echo number_format($sinistre['montant_estime'], 0, ',', ' ') . ' FC'; ?></td>
                        <td>
                            <span class="badge badge-<?php echo $sinistre['statut'] == 'declare' ? 'warning' : ($sinistre['statut'] == 'expertise' ? 'info' : ($sinistre['statut'] == 'approuve' ? 'success' : 'danger')); ?>">
                                <?php echo $sinistre['statut']; ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2024 Assurance_CO - Tous droits reserves</p>
        <p style="font-size: 13px; margin-top: 4px;">Republique Democratique du Congo</p>
    </footer>


</body>
</html>
</html>