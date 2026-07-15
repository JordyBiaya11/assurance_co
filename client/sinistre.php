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

$message = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $contrat_id = $_POST['contrat_id'];
    $date_sinistre = $_POST['date_sinistre'];
    $description = $_POST['description'];
    $lieu = $_POST['lieu'];
    $degats = $_POST['degats'];
    $montant_estime = $_POST['montant_estime'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO sinistres (contrat_id, date_sinistre, description, lieu, degats, montant_estime, statut) VALUES (?, ?, ?, ?, ?, ?, 'declare')");
        $stmt->execute([$contrat_id, $date_sinistre, $description, $lieu, $degats, $montant_estime]);
        $message = "Sinistre declare avec succes";
    } catch(PDOException $e) {
        $error = "Erreur: " . $e->getMessage();
    }
}

$sinistres = $pdo->prepare("
    SELECT s.*, v.marque, v.modele, v.immatriculation 
    FROM sinistres s 
    JOIN contrats c ON s.contrat_id = c.id 
    JOIN vehicules v ON c.vehicule_id = v.id 
    WHERE c.client_id = ?
    ORDER BY s.date_sinistre DESC
");
$sinistres->execute([$client_id]);
$sinistres = $sinistres->fetchAll();

$vehicules = $pdo->prepare("
    SELECT c.id as contrat_id, v.marque, v.modele, v.immatriculation 
    FROM contrats c 
    JOIN vehicules v ON c.vehicule_id = v.id 
    WHERE c.client_id = ? AND c.statut = 'actif'
");
$vehicules->execute([$client_id]);
$vehicules = $vehicules->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes sinistres - Assurance_CO</title>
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
            <a href="paiement.php">Mes paiements</a>
            <a href="sinistre.php" class="active">Mes sinistres</a>
            
            <a href="../logout.php">Deconnexion</a>
        </nav>
    </header>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Declarer un sinistre</h2>
            </div>
            <?php if($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>
            <?php if($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if(!empty($vehicules)): ?>
            <form method="POST">
                <div class="grid-2">
                    <div class="form-group">
                        <label>Vehicule assure *</label>
                        <select name="contrat_id" class="form-control" required>
                            <option value="">Selectionner</option>
                            <?php foreach($vehicules as $v): ?>
                                <option value="<?php echo $v['contrat_id']; ?>">
                                    <?php echo htmlspecialchars($v['marque'] . ' ' . $v['modele'] . ' - ' . $v['immatriculation']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Date du sinistre *</label>
                        <input type="date" name="date_sinistre" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Lieu *</label>
                        <input type="text" name="lieu" class="form-control" placeholder="Kinshasa, Gombe..." required>
                    </div>
                    <div class="form-group">
                        <label>Montant estime (FC) *</label>
                        <input type="number" name="montant_estime" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Type de degats</label>
                        <select name="degats" class="form-control">
                            <option value="mineurs">Mineurs</option>
                            <option value="moderes">Moderes</option>
                            <option value="graves">Graves</option>
                            <option value="perte_totale">Perte totale</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Decrivez les circonstances..."></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%; padding:12px;">Declarer</button>
            </form>
            <?php else: ?>
                <div class="alert alert-info">Vous n'avez pas de contrat actif pour declarer un sinistre.</div>
            <?php endif; ?>
        </div>

        <div class="card">
            <div class="card-header">
                <h2>Historique des sinistres</h2>
            </div>
            <?php if(empty($sinistres)): ?>
                <div class="alert alert-info">Aucun sinistre declare.</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Vehicule</th>
                            <th>Date</th>
                            <th>Lieu</th>
                            <th>Montant</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($sinistres as $s): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($s['marque'] . ' ' . $s['modele']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($s['date_sinistre'])); ?></td>
                            <td><?php echo htmlspecialchars($s['lieu']); ?></td>
                            <td><?php echo number_format($s['montant_estime'], 0, ',', ' ') . ' FC'; ?></td>
                            <td>
                                <span class="badge badge-<?php echo $s['statut'] == 'declare' ? 'warning' : ($s['statut'] == 'expertise' ? 'info' : ($s['statut'] == 'approuve' ? 'success' : 'danger')); ?>">
                                    <?php echo $s['statut']; ?>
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