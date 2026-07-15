<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

$message = '';
$error = '';

$contrats = $pdo->query("
    SELECT c.*, u.nom as client_nom, v.marque, v.modele, v.immatriculation 
    FROM contrats c 
    JOIN clients cl ON c.client_id = cl.id 
    JOIN utilisateurs u ON cl.utilisateur_id = u.id 
    JOIN vehicules v ON c.vehicule_id = v.id 
    WHERE c.statut = 'actif'
    ORDER BY u.nom
")->fetchAll();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $contrat_id = $_POST['contrat_id'];
    $montant = $_POST['montant'];
    $methode = $_POST['methode'];
    $reference = trim($_POST['reference']);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO paiements (contrat_id, montant, methode, reference, statut) VALUES (?, ?, ?, ?, 'paye')");
        $stmt->execute([$contrat_id, $montant, $methode, $reference]);
        $message = "Paiement enregistre avec succes";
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
    <title>Ajouter un paiement - Assurance_CO</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="logo-container">
            <div class="logo">
                <img src="../icons8-voiture-100.png" alt="Logo Assurance_CO">
            </div>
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
        <div class="section-card">
            <div class="section-header">
                <h2>Enregistrer un paiement</h2>
                <a href="paiements.php" class="btn btn-outline">Retour</a>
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
                        <label>Contrat</label>
                        <select name="contrat_id" class="form-control" required>
                            <option value="">Selectionner un contrat</option>
                            <?php foreach($contrats as $c): ?>
                                <option value="<?php echo $c['id']; ?>">
                                    <?php echo htmlspecialchars($c['client_nom'] . ' - ' . $c['marque'] . ' ' . $c['modele'] . ' (' . $c['immatriculation'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Montant (FC)</label>
                        <input type="number" name="montant" class="form-control" placeholder="0" required>
                    </div>
                    <div class="form-group">
                        <label>Methode de paiement</label>
                        <select name="methode" class="form-control" required>
                            <option value="especes">Especes</option>
                            <option value="banque">Virement bancaire</option>
                            <option value="mobile_money">Mobile Money</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Reference</label>
                        <input type="text" name="reference" class="form-control" placeholder="Numero de reference...">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px;">Enregistrer le paiement</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Assurance_CO - Tous droits reserves</p>
        <p style="font-size: 13px; margin-top: 4px;">Republique Democratique du Congo</p>
    </footer>


</body>
</html>