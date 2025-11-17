<?php
declare(strict_types=1);

/**
 * Formulaire de modification
 * - Récupère l'ID en GET
 * - Charge l'adhérent pour pré-remplir
 * - Si absent / introuvable -> message d'erreur
 */

require_once __DIR__ . '/../../config/connexionBdd.php';
require_once __DIR__ . '/../models/model_adherents.php';

$succes = '';
$erreur = '';
$adherent = null;

// Récupère l'ID depuis l'URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    $erreur = "Identifiant invalide.";
} else {
    $adherent = afficherListAdherentsId($connexion, $id);
    if (!$adherent) {
        $erreur = "Adhérent introuvable.";
    }
}

// Vue (ex: /views/crudAdherents/formModifier.php)
// Elle devra utiliser $adherent['numAdherent'], ['nom'], ['adresse'], ...
include __DIR__ . '/../views/crudAdherents/formModifier.php';