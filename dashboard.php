<?php
// dashboard.php
require_once 'Session.php';

// Sécurité : On démarre la session et on vérifie si l'utilisateur a le droit d'être ici
Session::demarrer();

if (!Session::estConnecte()) {
    // Si l'utilisateur n'est pas connecté, on le renvoie à la page de connexion
    header("Location: index.php");
    exit();
}

// On récupère les informations de l'utilisateur stockées en session
$nomUtilisateur = $_SESSION['user_nom'];
$roleUtilisateur = $_SESSION['user_role'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - FasiChat Classroom</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background-color: #f4f6f9; color: #333; }
        .navbar { background-color: #343a40; color: white; padding: 15px 20px; display: flex; justify-content: space-between; align-items: center; }
        .navbar h1 { margin: 0; font-size: 20px; }
        .navbar a { color: #ffc107; text-decoration: none; font-weight: bold; }
        .container { max-width: 1200px; margin: 30px auto; padding: 0 20px; }
        .welcome-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .role-badge { background-color: #007bff; color: white; padding: 4px 10px; border-radius: 20px; font-size: 14px; display: inline-block; margin-top: 5px; }
        
        /* Grille des fonctionnalités */
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); border-top: 4px solid #007bff; }
        .card.admin { border-top-color: #dc3545; } /* Rouge pour l'administration */
        .card h3 { margin-top: 0; color: #222; }
        .card p { color: #666; font-size: 14px; }
        .btn { display: inline-block; background-color: #007bff; color: white; padding: 8px 15px; border-radius: 4px; text-decoration: none; margin-top: 10px; font-size: 14px; }
        .btn:hover { background-color: #0056b3; }
        .btn.admin-btn { background-color: #dc3545; }
        .btn.admin-btn:hover { background-color: #bd2130; }
    </style>
</head>
<body>

<div class="navbar">
    <h1>FasiChat Classroom</h1>
    <div>
        <span>En ligne : <strong><?php echo htmlspecialchars($nomUtilisateur, ENT_QUOTES, 'UTF-8'); ?></strong></span> | 
        <a href="logout.php">Déconnexion</a>
    </div>
</div>

<div class="container">
    <div class="welcome-card">
        <h2>Bienvenue, <?php echo htmlspecialchars($nomUtilisateur, ENT_QUOTES, 'UTF-8'); ?> !</h2>
        <div class="role-badge">Rôle : <?php echo htmlspecialchars($roleUtilisateur, ENT_QUOTES, 'UTF-8'); ?></div>
    </div>

    <div class="grid">
        <div class="card">
            <h3>📢 Onglet Valve</h3>
            <p>Consultez les annonces et notes officielles de l'administration de la faculté.</p>
            <a href="valve.php" class="btn">Ouvrir le Valve</a>
        </div>

        <?php if ($roleUtilisateur !== 'Apparitaire'): ?>
            <div class="card">
                <h3>💬 Messagerie & Cours</h3>
                <p>Accédez à vos discussions privées et aux murs pédagogiques de vos promotions.</p>
                <a href="messagerie.php" class="btn">Accéder aux messages</a>
            </div>
        <?php endif; ?>

        <?php if ($roleUtilisateur === 'Apparitaire'): ?>
            <div class="card admin">
                <h3>🛠️ Administration du Valve</h3>
                <p>Option exclusive à votre rôle. Vous pouvez publier, modifier ou supprimer des annonces.</p>
                <a href="gestion_valve.php" class="btn admin-btn">Gérer les annonces</a>
            </div>
        <?php endif; ?>

        <?php if ($roleUtilisateur === 'Doyen' || $roleUtilisateur === 'Vice-Doyen'): ?>
            <div class="card admin">
                <h3>📅 Convoquer une Réunion</h3>
                <p>Envoyez une convocation officielle et collective à tous les enseignants et assistants.</p>
                <a href="creer_convocation.php" class="btn admin-btn">Créer une convocation</a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>