<?php
declare(strict_types=1);

/**
 * Traitement : création (POST)
 * - Valide les champs,
 * - Appelle creation_participe(...),
 * - Prépare $messages et ré-affiche le formulaire.
 */

require_once __DIR__ . '/../../config/connexionBdd.php';
require_once __DIR__ . '/../models/model_participations.php';

$messages = '';
$numAdherent = '';
$numSeance = '';
$noteAppreciation = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lire / normaliser
    $numAdherent = (int)($_POST['numAdherent'] ?? 0);
    $numSeance   = (int)($_POST['numSeance'] ?? 0);
    $noteAppreciation = ($_POST['noteAppreciation'] === '' ? null : (int)$_POST['noteAppreciation']);

    // Validations simples
    $errors = [];
    if ($numAdherent <= 0) $errors[] = "Adhérent invalide.";
    if ($numSeance   <= 0) $errors[] = "Séance invalide.";
    if ($noteAppreciation !== null && ($noteAppreciation < 0 || $noteAppreciation > 5)) {
        $errors[] = "La note doit être comprise entre 0 et 5 (ou laissée vide).";
    }

    if (!empty($errors)) {
        $messages = implode($errors);
    } else {
        // Modèle
        if (creation_participe($connexion, $numAdherent, $numSeance, $noteAppreciation)) {
            $succes = 'Participation enregistrée.';
            // vider les champs
            $numAdherent = $numSeance = '';
            $noteAppreciation = '';
        } else {
            $errors = 'Erreur : vérifie les champs (doublon ou contrainte).';
        }
    }
}

// Recharger listes pour la vue
$listeAdherents = liste_adherents($connexion);
$listeSeances   = liste_seances($connexion);

include __DIR__ . '/../views/crudParticipes/formCreation.php';