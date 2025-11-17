<?php
declare(strict_types=1);

/**
 * Liste des participations avec infos (adhérent, activité, date, heure).
 * - Aucune logique complexe ici.
 * - $messages optionnel (par exemple après une suppression si tu n’utilises pas de redirection).
 */

require_once __DIR__ . '/../../config/connexionBdd.php';
require_once __DIR__ . '/../models/model_participations.php';

$messages = '';

$participations = participation_all($connexion);

// Vue (tu utilises "participation.php" au singulier)
include __DIR__ . '/../views/participation.php';