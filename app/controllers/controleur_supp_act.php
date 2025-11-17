<?php

declare(strict_types=1);

/**
 * Contrôleur : Suppression (POST)
 * - Vérifie l’ID (hidden dans le formulaire)
 * - Appelle `supprimer_activite(...)` du modèle
 * - Prépare $succes / $erreur
 * - Recharge la liste pour affichage
 *
 * Astuce UX : Dans la vue, mets un onsubmit="return confirm('...');" sur le <form>
 * pour confirmer côté navigateur avant d'envoyer.
 */

include(__DIR__. "/../../config/connexionBdd.php"); 
include(__DIR__. "/../models/model_activites.php");

$succes = '';
$erreur = '';

// 1) Vérifier que la requête vient bien d’un formulaire POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 2) Récupérer et valider l’ID
    $id = (int)($_POST['id'] ?? 0);

    if ($id <= 0) {
        $erreur = "Formulaire incomplet.";
    } else {
        // 3) Supprimer via le modèle
        $ok = supprimer_activite($connexion, $id);

        // 4) Message selon le résultat
        if ($ok) {
            $succes = "Activité supprimée.";
        } else {
            // Cas fréquent : contrainte FK depuis Seances → MySQL bloque
            $erreur = "Suppression impossible : l'activité est peut-être utilisée par des séances.";
        }
    }
}

// 5) Recharger la liste des activités pour ré-affichage
$activites = afficherActivites($connexion);

// 6) Afficher la vue principale avec $succes / $erreur
include (__DIR__ . '/../views/activites.php');
