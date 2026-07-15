<?php
session_start();
require_once '../config/database.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

$clients = $pdo->query("
    SELECT c.*, u.nom, u.email, u.telephone, u.date_creation 
    FROM clients c 
    JOIN utilisateurs u ON c.utilisateur_id = u.id 
    ORDER BY u.nom
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clients - Assurance_CO</title>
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
            <a href="clients.php" class="active">Clients</a>
            <a href="contrats.php">Contrats</a>
            <a href="paiements.php">Paiements</a>
            <a href="sinistres.php">Sinistres</a>
            <a href="../logout.php">Deconnexion</a>
        </nav>
    </header>

    <div class="container">
        <div class="card">
            <div class="card-header">
                <h2>Clients</h2>
                <a href="ajouter_client.php" class="btn btn-primary">Ajouter un client</a>
            </div>
            <?php if(empty($clients)): ?>
                <div class="alert alert-info">Aucun client</div>
            <?php else: ?>
                <table>
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Telephone</th>
                            <th>Ville</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($clients as $c): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($c['nom']); ?></td>
                            <td><?php echo htmlspecialchars($c['email']); ?></td>
                            <td><?php echo htmlspecialchars($c['telephone']); ?></td>
                            <td><?php echo htmlspecialchars($c['ville']); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($c['date_creation'])); ?></td>
                            <td>
                                <a href="supprimer_client.php?id=<?php echo $c['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce client ?')">Supprimer</a>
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