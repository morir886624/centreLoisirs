<?php
declare(strict_types=1);

/**
 * Formulaire: création d'une séance.
 * - Charge la liste des activités pour le <select>.
 * - Prépare $succes/$erreur (vides) et $old (champs du formulaire).
 * - N'effectue aucun traitement ici.
 */

require_once __DIR__ . '/../../config/connexionBdd.php';
require_once __DIR__ . '/../models/model_seances.php';

// Messages éventuels pour la vue
$succes = '';
$erreur = '';

// Valeurs (ré)affichées dans le formulaire
$old = [
    'dateDebut'   => '',
    'heureDebut'  => '',
    'numActivite' => '',
];

// Liste des activités pour le <select>
$listeActivites = activites_list_min($connexion);

// Vue
include( __DIR__ . '/../views/crudSeances/formCreation.php');