<?php
declare(strict_types=1);

/**
 * Traitement: mise à jour (POST)
 * - Valide rapidement les champs,
 * - Appelle modification_seance(...),
 * - Prépare $succes / $erreur,
 * - Recharge $seance et la liste des activités,
 * - Réaffiche la vue de modification.
 */

require_once __DIR__ . '/../../config/connexionBdd.php';
require_once __DIR__ . '/../models/model_seances.php';

$succes = '';
$erreur = '';
$seance = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = (int)($_POST['id'] ?? 0);
    $dateDebut   = trim((string)($_POST['dateDebut'] ?? ''));
    $heureDebut  = trim((string)($_POST['heureDebut'] ?? ''));
    $numActivite = (int)($_POST['numActivite'] ?? 0);

    // Validations minimales (même logique que création)
    $messages = [];
    $valid = true;


    if (!$valid) {
        $erreur =implode('<br>', $messages);
    } else {
        $ok = modification_seance($connexion, $id, $dateDebut, $heureDebut, $numActivite);
        if ($ok) {
            $succes = 'Séance mise à jour avec succès.';
        } else {
            $erreur = 'Erreur lors de la mise à jour (valeurs invalides, activité inexistante, ou BDD).';
        }
    }

    // Recharger la séance pour réafficher le formulaire avec les valeurs à jour (ou anciennes si KO)
    if ($id > 0) {
        $seance = seance_get($connexion, $id);
    }
} else {
    $erreur = "Méthode non autorisée.";
}

// Liste des activités pour le <select>
$listeActivites = activites_list_min($connexion);

// Vue
include __DIR__ . '/../views/crudSeances/formModifier.php';