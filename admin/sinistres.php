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
    WHERE c.client_id = ?
    ORDER BY c.date_debut DESC
");
$contrats->execute([$client['id']]);
$contrats = $contrats->fetchAll();

$sinistres = $pdo->prepare("
    SELECT s.*, v.marque, v.modele 
    FROM sinistres s 
    JOIN contrats c ON s.contrat_id = c.id 
    JOIN vehicules v ON c.vehicule_id = v.id 
    WHERE c.client_id = ?
    ORDER BY s.date_sinistre DESC
");
$sinistres->execute([$client['id']]);
$sinistres = $sinistres->fetchAll();

$paiements = $pdo->prepare("
    SELECT p.*, v.marque, v.modele 
    FROM paiements p 
    JOIN contrats c ON p.contrat_id = c.id 
    JOIN vehicules v ON c.vehicule_id = v.id 
    WHERE c.client_id = ?
    ORDER BY p.date_paiement DESC
");
$paiements->execute([$client['id']]);
$paiements = $paiements->fetchAll();

$total_paye = 0;
foreach($paiements as $p) {
    $total_paye += $p['montant'];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon espace - Assurance_CO</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="logo-container">
            <div class="logo"><img src="../icons8-voiture-100.png" alt="Logo"></div>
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
        <div class="card">
            <div class="card-header">
                <h2>Mon profil</h2>
            </div>
            <div style="display:flex; gap:20px; flex-wrap:wrap;">
                <div style="flex:1; min-width:200px;">
                    <h3 style="color:var(--blue-dark);"><?php echo htmlspecialchars($client['nom']); ?></h3>
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($client['email']); ?></p>
                    <p><strong>Telephone:</strong> <?php echo htmlspecialchars($client['telephone']); ?></p>
                    <p><strong>Adresse:</strong> <?php echo htmlspecialchars($client['adresse']); ?></p>
                    <p><strong>Ville:</strong> <?php echo htmlspecialchars($client['ville'] . ', ' . $client['province']); ?></p>
                    <p><strong>Membre depuis:</strong> <?php echo date('d/m/Y', strtotime($client['date_creation'])); ?></p>
                </div>
                <div style="display:flex; gap:15px; flex-wrap:wrap;">
                    <div class="stat-card" style="min-width:100px;">
                        <div class="number"><?php echo count($vehicules); ?></div>
                        <div class="label">Vehicules</div>
                    </div>
                    <div class="stat-card" style="min-width:100px;">
                        <div class="number"><?php echo count($contrats); ?></div>
                        <div class="label">Contrats</div>
                    </div>
                    <div class="stat-card" style="min-width:100px;">
                        <div class="number"><?php echo number_format($total_paye, 0, ',', ' ') . ' FC'; ?></div>
                        <div class="label">Total paye</div>
                    </div>
                </div>
            </div>
        </div>

        <?php if(!empty($contrats)): ?>
        <div class="card">
            <div class="card-header">
                <h2>Mes contrats</h2>
                <a href="contrat.php" class="btn btn-primary btn-sm">Voir tous</a>
            </div>
            <table>
                <thead>
                    <tr><th>Vehicule</th><th>Immatriculation</th><th>Type</th><th>Prime</th><th>Statut</th></tr>
                </thead>
                <tbody>
                    <?php foreach(array_slice($contrats, 0, 3) as $c): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($c['marque'] . ' ' . $c['modele']); ?></td>
                        <td><?php echo htmlspecialchars($c['immatriculation']); ?></td>
                        <td><?php echo str_replace('_', ' ', $c['type_assurance']); ?></td>
                        <td><?php echo number_format($c['prime_mensuelle'], 0, ',', ' ') . ' FC'; ?></td>
                        <td><span class="badge badge-<?php echo $c['statut'] == 'actif' ? 'success' : 'danger'; ?>"><?php echo $c['statut']; ?></span></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

    <footer>
        <p>&copy; 2024 Assurance_CO</p>
    </footer>

   
</body>
</html>