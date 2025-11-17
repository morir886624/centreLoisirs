<?php

declare(strict_types=1);

/**
 * Contrôleur : Formulaire de création
 * - N’affiche que le formulaire (aucun traitement)
 * - Prépare $old (pour re-remplir les champs après erreur)
 * - Affiche `views/crudActivites/formCreation.php`
 */

// Messages et valeurs par défaut
$succes = '';
$erreur = '';
$old = [
    'nom'          => '',
    'prixUnitaire' => '',
    'coutUnitaire' => '',
];

// Affichage de la vue du formulaire
include( __DIR__ . '/../views/crudActivites/formCreation.php');
