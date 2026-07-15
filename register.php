<?php
session_start();
require_once 'config/database.php';

if(isset($_SESSION['user_id'])) {
    if($_SESSION['role'] == 'admin') {
        header('Location: admin/index.php');
    } else {
        header('Location: client/index.php');
    }
    exit();
}

$message = '';
$error = '';

$provinces = ['Kinshasa', 'Kongo Central', 'Kwango', 'Kwilu', 'Mai-Ndombe', 'Equateur', 'Tshopo', 'Haut-Uele', 'Ituri', 'Nord-Kivu', 'Sud-Kivu', 'Maniema', 'Tanganyika', 'Haut-Lomami', 'Lualaba', 'Haut-Katanga', 'Lomami', 'Sankuru', 'Kasai', 'Kasai-Central', 'Kasai-Oriental'];

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = trim($_POST['nom']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $adresse = trim($_POST['adresse']);
    $ville = trim($_POST['ville']);
    $province = $_POST['province'];
    $date_naissance = $_POST['date_naissance'];
    $num_identification = trim($_POST['num_identification']);
    
    if(empty($nom) || empty($email) || empty($password) || empty($telephone)) {
        $error = 'Veuillez remplir tous les champs obligatoires';
    } elseif($password !== $confirm_password) {
        $error = 'Les mots de passe ne correspondent pas';
    } elseif(strlen($password) < 6) {
        $error = 'Le mot de passe doit contenir au moins 6 caracteres';
    } else {
        try {
            $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ? OR username = ?");
            $check->execute([$email, $email]);
            if($check->rowCount() > 0) {
                $error = 'Cet email est deja utilise';
            } else {
                $photo_client = '';
                if(isset($_FILES['photo_client']) && $_FILES['photo_client']['error'] == 0) {
                    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                    $filename = $_FILES['photo_client']['name'];
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    if(in_array($ext, $allowed)) {
                        if(!file_exists('uploads/clients')) {
                            mkdir('uploads/clients', 0777, true);
                        }
                        $photo_client = 'uploads/clients/' . uniqid() . '.' . $ext;
                        move_uploaded_file($_FILES['photo_client']['tmp_name'], $photo_client);
                    }
                }
                
                $pdo->beginTransaction();
                
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO utilisateurs (username, password, nom, email, telephone, role) VALUES (?, ?, ?, ?, ?, 'client')");
                $stmt->execute([$email, $hashed_password, $nom, $email, $telephone]);
                $user_id = $pdo->lastInsertId();
                
                $stmt = $pdo->prepare("INSERT INTO clients (utilisateur_id, adresse, ville, province, date_naissance, num_identification, photo) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$user_id, $adresse, $ville, $province, $date_naissance, $num_identification, $photo_client]);
                
                $pdo->commit();
                
                $message = "Compte cree avec succes. Vous pouvez maintenant vous connecter.";
            }
        } catch(PDOException $e) {
            $pdo->rollBack();
            $error = "Erreur: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Assurance_CO</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        .photo-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--blue-light);
            margin: 10px auto;
            display: none;
        }
        .photo-upload {
            text-align: center;
        }
        .photo-upload input[type="file"] {
            padding: 8px;
            border: 2px dashed var(--card-border);
            border-radius: 8px;
            width: 100%;
            cursor: pointer;
        }
        .auth-links {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--card-border);
        }
        .auth-links a {
            color: var(--blue-dark);
            text-decoration: none;
            font-weight: 600;
        }
        .auth-links a:hover {
            text-decoration: underline;
        }
        .required-star {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="auth-container" style="max-width: 700px;">
        <div class="login-logo">
            <img src="icons8-voiture-100.png" alt="Logo" style="width: 80px; height: 80px;">
            <h2 style="color: var(--blue-dark); margin-top: 10px;">Assurance_CO</h2>
            <p style="color: var(--text-secondary);">Creer votre compte client</p>
        </div>
        
        <?php if($message): ?>
            <div class="alert alert-success"><?php echo $message; ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data">
            <div class="grid-2">
                <div class="form-group">
                    <label>Nom complet <span class="required-star">*</span></label>
                    <input type="text" name="nom" class="form-control" required placeholder="Votre nom et prenom">
                </div>
                <div class="form-group">
                    <label>Email <span class="required-star">*</span></label>
                    <input type="email" name="email" class="form-control" required placeholder="votre@email.com">
                </div>
                <div class="form-group">
                    <label>Telephone <span class="required-star">*</span></label>
                    <input type="text" name="telephone" class="form-control" required placeholder="0812345678">
                </div>
                <div class="form-group">
                    <label>Date de naissance</label>
                    <input type="date" name="date_naissance" class="form-control">
                </div>
                <div class="form-group">
                    <label>Mot de passe <span class="required-star">*</span></label>
                    <input type="password" name="password" class="form-control" required placeholder="Minimum 6 caracteres">
                </div>
                <div class="form-group">
                    <label>Confirmer le mot de passe <span class="required-star">*</span></label>
                    <input type="password" name="confirm_password" class="form-control" required placeholder="Retapez votre mot de passe">
                </div>
                <div class="form-group">
                    <label>Adresse</label>
                    <input type="text" name="adresse" class="form-control" placeholder="Avenue, rue, quartier...">
                </div>
                <div class="form-group">
                    <label>Ville</label>
                    <input type="text" name="ville" class="form-control" placeholder="Kinshasa, Lubumbashi...">
                </div>
                <div class="form-group">
                    <label>Province</label>
                    <select name="province" class="form-control">
                        <option value="">Selectionner une province</option>
                        <?php foreach($provinces as $prov): ?>
                            <option value="<?php echo $prov; ?>"><?php echo $prov; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Numero d'identification</label>
                    <input type="text" name="num_identification" class="form-control" placeholder="Carte d'identite, Passeport...">
                </div>
            </div>

            <div class="form-group photo-upload">
                <label>Photo de profil (optionnel)</label>
                <input type="file" name="photo_client" accept="image/*" onchange="previewPhoto(this)">
                <img id="photo_preview" class="photo-preview" alt="Apercu photo">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 12px; margin-top: 10px;">
                S'inscrire
            </button>
        </form>
        
        <div class="auth-links">
            <p>Vous avez deja un compte ? <a href="login.php">Connectez-vous</a></p>
        </div>
    </div>

    <script>
        function previewPhoto(input) {
            const preview = document.getElementById('photo_preview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.style.display = 'block';
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>