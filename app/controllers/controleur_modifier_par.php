<?php
declare(strict_types=1);

/**
 * Traitement : modification (POST) d'une participation
 * - Reçoit oldNumAdherent / oldNumSeance (hidden) pour le WHERE
 * - Reçoit numAdherent / numSeance / noteAppreciation (SET)
 * - Valide, met à jour, prépare $succes / $erreur
 * - Recharge les listes et re-préremplit les champs
 * - La vue n'affiche aucun message : ils seront rendus par le layout
 */

require_once __DIR__ . '/../../config/connexionBdd.php';
require_once __DIR__ . '/../models/model_participations.php';
require_once __DIR__ . '/../models/model_seances.php';

$succes = '';
$erreur = '';
$messages = '';

$numAdherent = '';
$numSeance = '';
$noteAppreciation = '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $erreur = "Méthode non autorisée.";
} else {
    // Anciennes clés (WHERE)
    $oldNumAdherent = (int)($_POST['oldNumAdherent'] ?? 0);
    $oldNumSeance   = (int)($_POST['oldNumSeance']   ?? 0);

    // Nouvelles valeurs (SET)
    $newNumAdherent = (int)($_POST['numAdherent']    ?? 0);
    $newNumSeance   = (int)($_POST['numSeance']      ?? 0);
    $newNote        = ($_POST['noteAppreciation'] === '' ? null : (int)$_POST['noteAppreciation']);

    // Validations
    $errors = [];
    if ($oldNumAdherent <= 0 || $oldNumSeance <= 0) $errors[] = "Clés d’origine invalides.";
    if ($newNumAdherent <= 0) $errors[] = "Adhérent invalide.";
    if ($newNumSeance <= 0)   $errors[] = "Séance invalide.";
    if ($newNote !== null && ($newNote < 0 || $newNote > 5)) $errors[] = "La note doit être entre 0 et 5 (ou vide).";

    if (!empty($errors)) {
        $erreur = implode(' ', $errors);
        // Conserver les choix saisis pour re-préremplir
        $numAdherent      = (string)$newNumAdherent;
        $numSeance        = (string)$newNumSeance;
        $noteAppreciation = ($newNote === null) ? '' : (string)$newNote;
    } else {
        // Update
        $ok = participe_update($connexion, $oldNumAdherent, $oldNumSeance, $newNumAdherent, $newNumSeance, $newNote);
        if ($ok) {
            $succes = "Participation modifiée avec succès.";
            // Recharger depuis la BDD (valeurs à jour)
            $part = participe_get($connexion, $newNumAdherent, $newNumSeance);
            if ($part) {
                $numAdherent      = (string)$part['numAdherent'];
                $numSeance        = (string)$part['numSeance'];
                $noteAppreciation = ($part['noteAppreciation'] !== null) ? (string)$part['noteAppreciation'] : '';
            } else {
                // Fallback si la ligne est devenue introuvable
                $numAdherent      = (string)$newNumAdherent;
                $numSeance        = (string)$newNumSeance;
                $noteAppreciation = ($newNote === null) ? '' : (string)$newNote;
            }
        } else {
            $erreur = "Erreur lors de la mise à jour (clé en doublon, références manquantes ou BDD).";
            // Garder les saisies pour re-préremplir
            $numAdherent      = (string)$newNumAdherent;
            $numSeance        = (string)$newNumSeance;
            $noteAppreciation = ($newNote === null) ? '' : (string)$newNote;
        }
    }
}

// Listes pour <select>
$listeAdherents = liste_adherents($connexion);
$listeSeances   = liste_seances($connexion);

// Réafficher la vue (aucun message direct dans la vue : layout s’en charge)
include __DIR__ . '/../views/crudParticipes/formModifier.php';