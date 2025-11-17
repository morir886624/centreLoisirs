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
include(__DIR__. "/../models/model_adherents.php");

$succes   = '';
$erreur   = '';
$messages = '';   // message "info" (ex: "Aucune activité trouvée")
$recherche = [];

// 1) Lire le terme saisi (accepte POST ou GET)
$nom = trim((string)($_POST['nom'] ?? $_GET['nom'] ?? ''));

if ($nom === '') {
    // 2) Pas de terme → message d’info
    $messages = "Veuillez saisir le nom d'adhérent.";
} else {
    // 3) Chercher via le modèle
    $recherche = adherent_search($connexion, $nom);

    // 4) Si aucun résultat
    if (empty($recherche)) {
        $messages = "Aucune adhérent trouvée pour « " . htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') . " ».";
    }
}

// 5) Optionnel : aussi charger la liste complète en bas de la page
$listAdherent = afficherListAdherents($connexion);

// 6) Afficher la vue principale (elle doit gérer l’affichage conditionnel de $recherche)
include (__DIR__ . '/../views/adherents.php');