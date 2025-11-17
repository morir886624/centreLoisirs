<?php
declare(strict_types=1);

/**
 * Contrôleur : Liste des activités
 * - Charge la connexion PDO
 * - Charge le modèle des activités
 * - Récupère toutes les activités
 * - Passe les données à la vue `views/activites.php`
 */
require_once __DIR__ . '/../../config/connexionBdd.php';
require_once __DIR__ . '/../models/model_activites.php';

// Variables de message (affichées en haut de la vue si besoin)
$succes = '';
$erreur = '';

// Récupération des données via le modèle
$activites = afficherActivites($connexion);

// Affichage de la vue principale (tableau + actions)
include (__DIR__. '/../views/activites.php');