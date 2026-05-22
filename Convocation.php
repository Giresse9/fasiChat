<?php
// Convocable.php
interface Convocable {
    public function convoquer(string $objet, string $dateHeure, string $lieu, string $description);
}