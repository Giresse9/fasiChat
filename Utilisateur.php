<?php
// Utilisateur.php
require_once 'BaseDeDonnees.php';
require_once 'Session.php';

abstract class Utilisateur {
    protected $id;
    protected  $nom;
    protected  $email;
    protected  $motDePasse;
    protected  $role;

    public function __construct( $id,  $nom,  $email,  $motDePasse,  $role) {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
        $this->motDePasse = $motDePasse;
        $this->role = $role;
    }

    //[span_0](start_span)// Getters indispensables pour l'encapsulation (sécurité des données)[span_0](end_span)
    public function getId() { 
        return $this->id; 
    }
    
    public function getNom() { 
        return $this->nom; 
    }
    
    public function getEmail() { 
        return $this->email; 
    }
    
    public function getRole() { 
        return $this->role; 
    }

    /**
     * [span_1](start_span)Méthode statique d'authentification[span_1](end_span)
     * [span_2](start_span)Utilise exclusivement des requêtes préparées PDO contre les injections SQL[span_2](end_span)
     */
    /**
     * Méthode statique d'authentification
     * Utilise exclusivement des requêtes préparées PDO contre les injections SQL
     */
    public static function connexion( string $email,  string $password) {
        // Récupération de l'accès unique PDO via notre Singleton
        $db = BaseDeDonnees::getConnexion(); 

        // Requête préparée pour sécuriser l'accès
        $stmt = $db->prepare("SELECT * FROM utilisateurs WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $donneesUser = $stmt->fetch();

        // Si l'utilisateur existe et que son mot de passe correspond
        if ($donneesUser && password_verify($password, $donneesUser['mot_de_passe'])) {
            // On stocke les informations de l'acteur en session sécurisée
            Session::connecter($donneesUser['id'], $donneesUser['nom'], $donneesUser['role']);
            return true;
        }

        return false;
    }
}