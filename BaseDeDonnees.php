<?php
// BaseDeDonnees.php

class BaseDeDonnees {
    // Stocke l'unique instance PDO
    private static $instance = null;

    // Le constructeur est privé pour empêcher d'instancier la classe avec "new"
    private function __construct() {}

    public static function getConnexion() {
        if (self::$instance === null) {
            try {
                // Configuration des identifiants (Wamp par défaut : root / pas de mot de passe)
                $hote = 'localhost';
                $nomBdd = 'fasichat_classroom';
                $utilisateur = 'root';
                $motDePasse = '';

                self::$instance = new PDO(
                    "mysql:host=$hote;dbname=$nomBdd;charset=utf8",
                    $utilisateur,
                    $motDePasse,
                    [
                        // Active les exceptions pour bloquer le script en cas d'erreur SQL
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        // Retourne les données sous forme de tableau associatif par défaut
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        // Sécurité renforcée : désactive la simulation des requêtes préparées
                        PDO::ATTR_EMULATE_PREPARES => false,
                    ]
                );
            } catch (PDOException $e) {
                // En cas d'erreur, on arrête tout et on affiche le message
                die("Erreur de connexion à la base de données : " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}