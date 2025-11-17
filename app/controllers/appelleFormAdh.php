<?php
declare(strict_types=1);

/**
 * Formulaire de création d'un adhérent
 * - N'affiche que le formulaire (aucun traitement)
 * - Prépare $old (valeurs pré-remplies en cas d'erreur)
 */

// Pas besoin du modèle ici, juste la vue
$succes = '';
$erreur = '';
$old = [
    'nom'          => '',
    'adresse'      => '',
    'codePostal'   => '',
    'ville'        => '',
    'dateNaissance'=> '',
];

// Vue (ex: /views/crudAdherents/formCreation.php)
include __DIR__ . '/../views/crudAdherents/formCreation.php';