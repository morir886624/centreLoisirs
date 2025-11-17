<?php
declare(strict_types=1);

/**
 * Formulaire : création d'une participation
 * - Charge les listes (adhérents + séances) pour les <select>.
 * - Prépare $messages et les valeurs par défaut.
 * - N'effectue aucun traitement ici.
 */

require_once __DIR__ . '/../../config/connexionBdd.php';
require_once __DIR__ . '/../models/model_participations.php';
require_once __DIR__ . '/../models/model_seances.php'; // si tu veux utiliser seances_du_mois

$messages = '';

// Valeurs de formulaire (pour ré-affichage si besoin)
$numAdherent = '';
$numSeance = '';
$noteAppreciation = '';

// Listes pour les <select>
// Option A (toutes les séances) :
$listeSeances = liste_seances($connexion);
// Option B (seulement mois courant) :
// $seances = seances_du_mois($connexion);

$listeAdherents = liste_adherents($connexion);

// Vue
include __DIR__ . '/../views/crudParticipes/formCreation.php';