<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

$paiements = $pdo->query("
    SELECT p.*, u.nom as client_nom, v.marque, v.modele 
    FROM paiements p 
    JOIN contrats c ON p.contrat_id = c.id 
    JOIN clients cl ON c.client_id = cl.id 
    JOIN utilisateurs u ON cl.utilisateur_id = u.id 
    JOIN vehicules v ON c.vehicule_id = v.id 
    ORDER BY p.date_paiement DESC
")->fetchAll();

$contrats = $pdo->query("
    SELECT c.id, u.nom as client_nom, v.marque, v.modele, v.immatriculation 
    FROM contrats c 
    JOIN clients cl ON c.client_id = cl.id 
    JOIN utilisateurs u ON cl.utilisateur_id = u.id 
    JOIN vehicules v ON c.vehicule_id = v.id 
    WHERE c.statut = 'actif'
    ORDER BY u.nom
")->fetchAll();

$message = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $contrat_id = $_POST['contrat_id'];
    $montant = $_POST['montant'];
    $methode = $_POST['methode'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO paiements (contrat_id, montant, methode, statut) VALUES (?, ?, ?, 'paye')");
        $stmt->execute([$contrat_id, $montant, $methode]);
        $message = "Paiement enregistre";
    } catch(PDOException $e) {
        $error = "Erreur: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiements - Assurance_CO</title>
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
            <a href="contrats.php">Contrats</a>
            <a href="paiements.php" class="active">Paiements</a>
            <a href="sinistres.php">Sinistres</a>
          
            <a href="../logout.php">Deconnexion</a>
        </nav>
    </header>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Paiements</h2>
            </div>
            
            <?php if($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" style="margin-bottom: 20px; padding: 15px; background: var(--bg-primary); border-radius: 8px;">
                <div class="grid-2">
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Contrat</label>
                        <select name="contrat_id" class="form-control" required>
                            <option value="">Selectionner</option>
                            <?php foreach($contrats as $c): ?>
                                <option value="<?php echo $c['id']; ?>">
                                    <?php echo htmlspecialchars($c['client_nom'] . ' - ' . $c['marque'] . ' ' . $c['modele'] . ' (' . $c['immatriculation'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Montant (FC)</label>
                        <input type="number" name="montant" class="form-control" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 0;">
                        <label>Methode</label>
                        <select name="methode" class="form-control" required>
                            <option value="especes">Especes</option>
                            <option value="banque">Virement</option>
                            <option value="mobile_money">Mobile Money</option>
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 0; display: flex; align-items: flex-end;">
                        <button type="submit" class="btn btn-primary" style="width:100%;">Enregistrer</button>
                    </div>
                </div>
            </form>

            <?php if(empty($paiements)): ?>
                <div class="alert alert-info">Aucun paiement</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Client</th>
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
                            <td><?php echo htmlspecialchars($p['client_nom']); ?></td>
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