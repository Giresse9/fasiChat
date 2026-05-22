<?php
// index.php
require_once 'Utilisateur.php';
require_once 'Session.php';

// On démarre la session de manière sécurisée
Session::demarrer();

// Si l'utilisateur est déjà connecté, on le redirige directement vers le tableau de bord
if (Session::estConnecte()) {
    header("Location: dashboard.php");
    exit();
}

$erreur = null;

// Traitement du formulaire de connexion lorsqu'il est soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Récupération et nettoyage de l'email
    $emailBrut = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    
    // 2. Si filter_input renvoie false ou null, on force une chaîne vide, sinon on force en string
    $emailClean = $emailBrut ? (string)$emailBrut : '';
    
    // 3. Récupération sécurisée du mot de passe en forçant le type string
    $motDePasse = isset($_POST['mot_de_passe']) ? (string)$_POST['mot_de_passe'] : '';

    if (!empty($emailClean) && !empty($motDePasse)) {
        // L'appel à la méthode se fait maintenant avec deux chaînes de caractères garanties
        if (Utilisateur::connexion($emailClean, $motDePasse)) {
            header("Location: dashboard.php");
            exit();
        } else {
            $erreur = "Identifiants incorrects ou compte inexistant.";
        }
    } else {
        $erreur = "Veuillez remplir tous les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - FasiChat Classroom</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-container { background: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 100%; max-width: 400px; }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #666; }
        input[type="email"], input[type="password"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background-color: #007bff; border: none; color: white; border-radius: 4px; font-size: 16px; cursor: pointer; }
        button:hover { background-color: #0056b3; }
        .error-message { background-color: #f8d7da; color: #721c24; padding: 10px; border-radius: 4px; margin-bottom: 15px; text-align: center; }
        .info-box { background-color: #e2e3e5; color: #383d41; font-size: 12px; padding: 10px; border-radius: 4px; margin-top: 15px; text-align: center; }
    </style>
</head>
<body>

<div class="login-container">
    <h2>FasiChat Classroom</h2>
    
    <?php if ($erreur): ?>
        <div class="error-message"><?php echo htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form action="index.php" method="POST">
        <div class="form-group">
            <label for="email">Adresse Email Académique</label>
            <input type="email" id="email" name="email" required autocomplete="email">
        </div>
        
        <div class="form-group">
            <label for="mot_de_passe">Mot de passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
        </div>
        
        <button type="submit">Se connecter</button>
    </form>

    <div class="info-box">
        <strong>Comptes de test (Mot de passe : password123) :</strong><br>
        doyen@faculte.edu | etudiant@faculte.edu | apparitaire@faculte.edu
    </div>
</div>

</body>
</html>