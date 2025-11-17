<?php

declare(strict_types=1);

/**
 * Contrôleur : Mise à jour (POST)
 * - Valide les champs envoyés par le formulaire
 * - Appelle `modifier_activite(...)` du modèle
 * - Prépare $succes / $erreur
 * - Ré-affiche la vue du formulaire de modification
 */

include __DIR__ . '/../../config/connexionBdd.php';
include __DIR__ . '/../models/model_activites.php';

$succes = '';
$erreur = '';

// Valeurs nécessaires pour recharger le formulaire en cas d’erreur
$id           = (int)($_POST['id'] ?? 0);
$nomActivite  = trim((string)($_POST['nomActivite'] ?? ''));
$prixUnitaire = trim((string)($_POST['prixUnitaire'] ?? ''));
$coutUnitaire = trim((string)($_POST['coutUnitaire'] ?? ''));

// 1) Vérifier la méthode HTTP
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 2) Valider les champs
    if ($id <= 0 || $nomActivite === '' || $prixUnitaire === '' || $coutUnitaire === '' || !is_numeric($prixUnitaire) || !is_numeric($coutUnitaire)) {
        $erreur = "Champs invalides.";
    } else {
        // 3) Mettre à jour via le modèle
        $ok = modifier_activite($connexion, $id, $nomActivite, (float)$coutUnitaire, (float)$prixUnitaire);
             header("Location:/index.php?action=activites&op=index");
                exit();
        // 4) Message selon le résultat
        if ($ok) {
            $succes = "Activité mise à jour.";
        } else {
            $erreur = "Mise à jour impossible (activité introuvable ou identique).";
        }
    }
}

// 5) Ré-afficher la vue de modification avec $succes/$erreur et les valeurs (ré)introduites

// Vue d’édition
include( __DIR__ . '/../views/activites.php');