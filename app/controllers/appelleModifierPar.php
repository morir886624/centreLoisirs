<?php
declare(strict_types=1);

/**
 * Formulaire : modification d'une participation (pré-remplissage)
 * - Attend en GET : ?adherent=ID_ADH & ?seance=ID_SEA
 * - Charge la participation via participe_get(...)
 * - Alimente les listes pour les <select> :
 *     $listeAdherents (adhérents) et $seances (séances du mois)
 * - Prépare : $numAdherent, $numSeance, $noteAppreciation pour pré-sélection
 * - Affiche la vue: /views/crudParticipes/formModifier.php
 */

require_once __DIR__ . '/../../config/connexionBdd.php';
require_once __DIR__ . '/../models/model_participations.php';
require_once __DIR__ . '/../models/model_seances.php';

$messages = '';
$numAdherent = '';
$numSeance = '';
$noteAppreciation = '';

// 1) Récupérer les clés composites depuis l'URL
$adherentId = isset($_GET['adherent']) ? (int)$_GET['adherent'] : 0;
$seanceId   = isset($_GET['seance'])   ? (int)$_GET['seance']   : 0;

// 2) Charger la participation pour pré-remplir
if ($adherentId <= 0 || $seanceId <= 0) {
    $messages = 'Paramètres manquants ou invalides dans l’URL.';
} else {
    $part = participe_get($connexion, $adherentId, $seanceId);
    if (!$part) {
        $messages = 'Participation introuvable.';
    } else {
        // Valeurs sélectionnées pour les <select> + note
        $numAdherent      = (string)$part['numAdherent'];
        $numSeance        = (string)$part['numSeance'];
        $noteAppreciation = ($part['noteAppreciation'] !== null) ? (string)$part['noteAppreciation'] : '';
    }
}

// 3) Listes pour les <select>
//    - Ta vue utilise la variable $seances (pas listeSeances), donc on charge seances_du_mois()
$listeAdherents = liste_adherents($connexion);
$listeSeances   = liste_seances($connexion);

// 4) Afficher la vue (formulaire pré-rempli)
include __DIR__ . '/../views/crudParticipes/formModifier.php';