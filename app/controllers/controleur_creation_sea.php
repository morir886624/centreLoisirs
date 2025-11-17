<?php
declare(strict_types=1);

/**
 * Traitement: création (POST)
 * - Valide rapidement les champs (côté contrôleur),
 * - Appelle seance_create(...),
 * - Prépare $succes / $erreur + $old,
 * - Réaffiche le formulaire (sans redirection).
 */

require_once __DIR__ . '/../../config/connexionBdd.php';
require_once __DIR__ . '/../models/model_seances.php';

$succes = '';
$erreur = '';
$old = [
    'dateDebut'   => '',
    'heureDebut'  => '',
    'numActivite' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) Lecture & nettoyage
    $dateDebut   = trim((string)($_POST['dateDebut'] ?? ''));
    $heureDebut  = trim((string)($_POST['heureDebut'] ?? ''));
    $numActivite = (int)($_POST['numActivite'] ?? 0);

    // 2) Conserver pour réaffichage
    $old = [
        'dateDebut'   => $dateDebut,
        'heureDebut'  => $heureDebut,
        'numActivite' => ($numActivite > 0 ? (string)$numActivite : ''),
    ];

    // 3) Validations minimales côté contrôleur (filet)
    $messages = [];
    $valid = true;

    $d = DateTime::createFromFormat('Y-m-d', $dateDebut);
    if (!($d && $d->format('Y-m-d') === $dateDebut)) {
        $valid = false; $messages[] = "Date invalide (format attendu YYYY-MM-DD).";
    }
    $t = DateTime::createFromFormat('H:i', $heureDebut);
    if (!($t && $t->format('H:i') === $heureDebut)) {
        $valid = false; $messages[] = "Heure invalide (format attendu HH:MM).";
    }
    if ($numActivite <= 0) {
        $valid = false; $messages[] = "Activité invalide.";
    } elseif (!activite_exists($connexion, $numActivite)) {
        $valid = false; $messages[] = "L'activité sélectionnée n'existe pas.";
    }

    if (!$valid) {
        // On concatène en un seul message HTML simple (ta vue affiche)
        $erreur = implode($messages);
    } else {
        // 4) Appel du modèle (le modèle refait ses validations silencieuses + anti-doublon)
        $ok = seance_create($connexion, $dateDebut, $heureDebut, $numActivite);

        if ($ok) {
            $succes = "Séance créée avec succès.";
            // On vide le formulaire après succès
            $old = ['dateDebut'=>'','heureDebut'=>'','numActivite'=>''];
        } else {
            $erreur = "Impossible d'ajouter la séance (données invalides, doublon, ou erreur BDD).";
        }
    }
}

// Liste des activités pour le <select>
$listeActivites = activites_list_min($connexion);

// Vue
include __DIR__ . '/../views/crudSeances/formCreation.php';
