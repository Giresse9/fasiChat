<?php
// Session.php

class Session {
    
    // Démarre la session de manière sécurisée si ce n'est pas déjà fait
    public static function demarrer() {
        if (session_status() === PHP_SESSION_NONE) {
            // Configuration de sécurité des cookies de session
            session_start([
                'cookie_httponly' => true, // Empêche le vol de session via script JS (Faille XSS)
                'cookie_use_only_cookies' => true,
            ]);
        }
    }

    // Connecte un utilisateur en stockant ses infos essentielles en session
    public static function connecter(int $id, string $nom, string $role) {
        self::demarrer();
        $_SESSION['user_id'] = $id;
        $_SESSION['user_nom'] = $nom;
        $_SESSION['user_role'] = $role;
    }

    // Déconnecte l'utilisateur et détruit la session
    public static function deconnecter() {
        self::demarrer();
        $_SESSION = [];
        session_destroy();
        header("Location: index.php");
        exit();
    }

    // Vérifie si un utilisateur est actuellement connecté
    public static function estConnecte(){
        self::demarrer();
        return isset($_SESSION['user_id']);
    }

    // Récupère le rôle de l'utilisateur connecté
    public static function getRole() {
        self::demarrer();
        return $_SESSION['user_role'];
    }

    // FORCE un rôle spécifique. Si l'utilisateur n'a pas les droits, il est jeté.
    // Très utile pour l'Apparitaire sur le Valve ou le Doyen sur les convocations !
    public static function exigerRole(string $roleAutorise){
        self::demarrer();
        if (!self::estConnecte() || $_SESSION['user_role'] !== $roleAutorise) {
            // Redirection vers une page d'erreur ou d'accueil si pas autorisé
            header("Location: index.php?erreur=acces_refuse");
            exit();
        }
    }
}