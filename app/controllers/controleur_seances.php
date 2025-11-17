<?php
declare(strict_types=1);

/**
 * Liste des séances (mois courant)
 * - Charge les séances via seances_du_mois(...),
 * - Fournit un helper format_fr_date si absent (affichage),
 * - Affiche la vue seances.php
 */

require_once __DIR__ . '/../../config/connexionBdd.php';
require_once __DIR__ . '/../models/model_seances.php';

// Helper d'affichage (format FR) si non défini ailleurs
if (!function_exists('format_fr_date')) {
    function format_fr_date(string $d): string {  // d = 'YYYY-MM-DD'
        $dt = DateTime::createFromFormat('Y-m-d', $d);
        return $dt ? $dt->format('d/m/Y') : htmlspecialchars($d, ENT_QUOTES, 'UTF-8');
    }
}

// Messages optionnels
$succes = '';
$erreur = '';

// Données
$seances = seances_du_mois($connexion);

// Vue
include __DIR__ . '/../views/seances.php';