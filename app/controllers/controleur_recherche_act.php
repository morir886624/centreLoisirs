<?php

declare(strict_types=1);

/**
 * Contrôleur : Recherche
 * - Lit le terme saisi (POST ou GET)
 * - Appelle `activite_search(...)`
 * - Prépare $messages (info) si besoin
 * - Affiche la vue `views/activites.php` avec:
 *   - $recherche (résultats)
 *   - $activites (liste complète, si tu l’affiches en dessous)
 */

// 1) Dépendances
include(__DIR__. "/../../config/connexionBdd.php"); 
include(__DIR__. "/../models/model_activites.php");

$succes   = '';
$erreur   = '';
$messages = '';   // message "info" (ex: "Aucune activité trouvée")
$recherche = [];

// 1) Lire le terme saisi (accepte POST ou GET)
$nom = trim((string)($_POST['nom'] ?? $_GET['nom'] ?? ''));

if ($nom === '') {
    // 2) Pas de terme → message d’info
    $messages = "Veuillez saisir le nom d'activité.";
} else {
    // 3) Chercher via le modèle
    $recherche = activite_search($connexion, $nom);

    // 4) Si aucun résultat
    if (empty($recherche)) {
        $messages = "Aucune activité trouvée pour « " . htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') . " ».";
    }
}

// 5) Optionnel : aussi charger la liste complète en bas de la page
$activites = afficherActivites($connexion);

// 6) Afficher la vue principale (elle doit gérer l’affichage conditionnel de $recherche)
include (__DIR__ . '/../views/activites.php');