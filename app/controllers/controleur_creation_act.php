<?php

declare(strict_types=1);

/**
 * Contrôleur : Création (POST)
 * - Valide les champs envoyés par le formulaire
 * - Appelle `creation_activite(...)` du modèle
 * - Prépare $succes / $erreur pour la vue
 * - Ré-affiche le formulaire (avec $old si erreurs)
 */

include __DIR__ . '/../../config/connexionBdd.php';
include __DIR__ . '/../models/model_activites.php';

$succes = '';
$erreur = '';
$old = [
    'nom'          => '',
    'prixUnitaire' => '',
    'coutUnitaire' => '',
];

// Vérifie que la requête est bien un POST (soumission formulaire)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) Lire et nettoyer les champs
    $nom          = trim((string)($_POST['nom'] ?? ''));
    $prixUnitaire = trim((string)($_POST['prixUnitaire'] ?? ''));
    $coutUnitaire = trim((string)($_POST['coutUnitaire'] ?? ''));

    // 2) Conserver les valeurs pour ré-afficher en cas d’erreur
    $old = ['nom' => $nom, 'prixUnitaire' => $prixUnitaire, 'coutUnitaire' => $coutUnitaire];

    // 3) Validations simples (présence + numérique pour les montants)
    if ($nom === '' || $prixUnitaire === '' || $coutUnitaire === '' || !is_numeric($prixUnitaire) || !is_numeric($coutUnitaire)) {
        $erreur = "Tous les champs sont obligatoires et les montants doivent être numériques.";
    } else {
        // 4) Appel du modèle pour créer l’activité
        $ok = creation_activite($connexion, $nom, (float)$coutUnitaire, (float)$prixUnitaire);

        // 5) Messages selon le résultat
        if ($ok) {
            $succes = "Activité créée avec succès.";
            // On vide le formulaire après succès
            $old = ['nom' => '', 'prixUnitaire' => '', 'coutUnitaire' => ''];
        } else {
            // Doublon (contrainte UNIQUE) ou erreur BDD
            $erreur = "Impossible d’ajouter l’activité (doublon ou erreur BDD).";
        }
    }
}

// Afficher la même vue de formulaire avec messages + $old
include( __DIR__ . '/../views/crudActivites/formCreation.php');