<?php

// Informations de connexion à la base de données
$serveur = "localhost";
$utilisateur = "projetran";       // Nom d'utilisateur
$motdepasse = "moeid6624";      // Mot de passe
$basededonnees = "centre_loisirs";   // Nom de la base de données

try {
    // Création de la connexion PDO avec les paramètres spécifiés
    $connexion = new PDO(
        "mysql:host=$serveur;port=3306;dbname=$basededonnees;charset=utf8",
        $utilisateur,
        $motdepasse
    );

    // Configuration pour que PDO lance des exceptions en cas d'erreur
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Message facultatif pour confirmer la réussite de la connexion
    // echo "Connexion réussie !";
    // $messages = "Connexion réussie !";

} catch (PDOException $e) {
    // Affichage d'un message d'erreur en cas d'échec de la connexion
    echo "Échec de la connexion : " . $e->getMessage();
}
?>