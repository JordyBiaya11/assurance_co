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

$contrats = $pdo->prepare("
    SELECT c.*, v.marque, v.modele, v.immatriculation, v.couleur 
    FROM contrats c 
    JOIN vehicules v ON c.vehicule_id = v.id 
    WHERE c.client_id = ?
    ORDER BY c.date_debut DESC
");
$contrats->execute([$client_id]);
$contrats = $contrats->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes contrats - Assurance_CO</title>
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
            <a href="contrat.php" class="active">Mes contrats</a>
            <a href="paiement.php">Mes paiements</a>
            <a href="sinistre.php">Mes sinistres</a>
            
            <a href="../logout.php">Deconnexion</a>
        </nav>
    </header>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Mes contrats</h2>
            </div>
            <?php if(empty($contrats)): ?>
                <div class="alert alert-info">Vous n'avez pas encore de contrat.</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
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
                            <td><?php echo htmlspecialchars($c['marque'] . ' ' . $c['modele']); ?></td>
                            <td><?php echo htmlspecialchars($c['immatriculation']); ?></td>
                            <td><?php echo str_replace('_', ' ', $c['type_assurance']); ?></td>
                            <td><?php echo number_format($c['prime_mensuelle'], 0, ',', ' ') . ' FC'; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($c['date_debut'])); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($c['date_fin'])); ?></td>
                            <td>
                                <span class="badge badge-<?php echo $c['statut'] == 'actif' ? 'success' : 'danger'; ?>">
                                    <?php echo $c['statut']; ?>
                                </span>
                            </td>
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