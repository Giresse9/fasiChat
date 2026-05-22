<?php
// Etudiants.php
require_once 'Utilisateur.php';

class Etudiant extends Utilisateur {
    private string $promotion; // Exemple de propriété spécifique à l'étudiant

    public function __construct(int $id, string $nom, string $email, string $motDePasse, string $promotion) {
        // On appelle le constructeur de la classe parente Utilisateur
        parent::__construct($id, $nom, $email, $motDePasse, 'Etudiant');
        $this->promotion = $promotion;
    }
    
    public function getPromotion(): string { return $this->promotion; }
}