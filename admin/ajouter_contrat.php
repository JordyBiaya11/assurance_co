<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

$message = '';
$error = '';

$clients = $pdo->query("
    SELECT c.id, u.nom, u.email 
    FROM clients c 
    JOIN utilisateurs u ON c.utilisateur_id = u.id 
    ORDER BY u.nom
")->fetchAll();

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $client_id = $_POST['client_id'];
    $marque = trim($_POST['marque']);
    $modele = trim($_POST['modele']);
    $annee = $_POST['annee'];
    $immatriculation = trim($_POST['immatriculation']);
    $num_chassis = trim($_POST['num_chassis']);
    $couleur = trim($_POST['couleur']);
    $type_assurance = $_POST['type_assurance'];
    $prime_mensuelle = $_POST['prime_mensuelle'];
    $date_debut = $_POST['date_debut'];
    $date_fin = $_POST['date_fin'];
    
    try {
        $pdo->beginTransaction();
        
        $stmt = $pdo->prepare("INSERT INTO vehicules (client_id, marque, modele, annee, immatriculation, num_chassis, couleur) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$client_id, $marque, $modele, $annee, $immatriculation, $num_chassis, $couleur]);
        $vehicule_id = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("INSERT INTO contrats (client_id, vehicule_id, type_assurance, prime_mensuelle, date_debut, date_fin, statut) VALUES (?, ?, ?, ?, ?, ?, 'actif')");
        $stmt->execute([$client_id, $vehicule_id, $type_assurance, $prime_mensuelle, $date_debut, $date_fin]);
        
        $pdo->commit();
        $message = "Contrat ajoute avec succes";
    } catch(PDOException $e) {
        $pdo->rollBack();
        $error = "Erreur: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un contrat - Assurance_CO</title>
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
                <h2>Nouveau contrat</h2>
                <a href="contrats.php" class="btn btn-primary btn-sm">Retour</a>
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
                        <label>Client *</label>
                        <select name="client_id" class="form-control" required>
                            <option value="">Selectionner</option>
                            <?php foreach($clients as $c): ?>
                                <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['nom'] . ' - ' . $c['email']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Type d'assurance *</label>
                        <select name="type_assurance" class="form-control" required>
                            <option value="tous_risques">Tous risques</option>
                            <option value="tiers">Tiers</option>
                            <option value="vol_incendie">Vol et incendie</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Marque *</label>
                        <input type="text" name="marque" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Modele *</label>
                        <input type="text" name="modele" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Annee</label>
                        <input type="number" name="annee" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Immatriculation *</label>
                        <input type="text" name="immatriculation" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Numero chassis</label>
                        <input type="text" name="num_chassis" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Couleur</label>
                        <input type="text" name="couleur" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Prime mensuelle (FC) *</label>
                        <input type="number" name="prime_mensuelle" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Date de debut *</label>
                        <input type="date" name="date_debut" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Date de fin *</label>
                        <input type="date" name="date_fin" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" style="width:100%; padding:12px;">Ajouter le contrat</button>
            </form>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 Assurance_CO</p>
    </footer>


</body>
</html>