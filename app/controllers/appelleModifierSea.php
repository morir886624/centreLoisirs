<?php
declare(strict_types=1);

/**
 * Formulaire: modification
 * - Récupère l'ID (GET ?id=...),
 * - Charge la séance et la liste des activités,
 * - Affiche la vue de modification (pré-remplie).
 */

require_once __DIR__ . '/../../config/connexionBdd.php';
require_once __DIR__ . '/../models/model_seances.php';

$succes = '';
$erreur = '';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$seance = null;

if ($id <= 0) {
    $erreur = "Identifiant de séance manquant.";
} else {
    $seance = seance_get($connexion, $id);
    if (!$seance) {
        $erreur = "Séance introuvable.";
    }
}

// Liste des activités pour le <select>
$listeActivites = activites_list_min($connexion);

// Vue (pré-remplie si $seance)
include __DIR__ . '/../views/crudSeances/formModifier.php';