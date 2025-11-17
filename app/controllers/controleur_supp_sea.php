<?php
declare(strict_types=1);

/**
 * Suppression d'une séance (POST)
 * - Valide l'ID,
 * - Appelle suppression_seance(...),
 * - Recharge la liste et affiche la vue avec $succes / $erreur.
 *
 * Si tu veux une confirmation côté client:
 *  - Version rapide: onsubmit="return confirm('Supprimer ?');"
 *  - Version modale: voir la solution modale qu'on a faite ensemble.
 */

require_once __DIR__ . '/../../config/connexionBdd.php';
require_once __DIR__ . '/../models/model_seances.php';

$succes = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id <= 0) {
        $erreur = "Formulaire incomplet (id manquant).";
    } else {
        $ok = suppression_seance($connexion, $id);
        if ($ok) {
            $succes = "Séance supprimée.";
        } else {
            $erreur = "Suppression impossible (erreur BDD ou contrainte).";
        }
    }
} else {
    $erreur = "Méthode non autorisée.";
}

// Données
$seances = seances_du_mois($connexion);

// Vue
include __DIR__ . '/../views/seances.php';
/*
// Variante avec redirection simple (pas de message sans session)
if ($ok ?? false) {
    header('Location: /index.php?action=seances&op=index');
    exit;
}
*/