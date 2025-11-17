<?php
declare(strict_types=1);

/**
 * Suppression d'un adhérent (POST)
 * - Valide l'ID reçu
 * - Appelle supprimerAdherent(...)
 * - Affiche la liste avec $succes/$erreur
 *
 * NOTE: si tu préfères rediriger, remplace l'inclusion de la vue par un header('Location: ...');
 */

require_once __DIR__ . '/../../config/connexionBdd.php';
require_once __DIR__ . '/../models/model_adherents.php';

$succes = '';
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);

    if ($id <= 0) {
        $erreur = "Formulaire incomplet (id manquant).";
    } else {
        $ok = supprimerAdherent($connexion, $id);
        if ($ok) {
            $succes = "Adhérent supprimé.";
        } else {
            // Cas fréquent: contrainte FK (ex: Participe)
            $erreur = "Suppression impossible : cet adhérent est peut-être lié à des participations.";
        }
    }
} else {
    $erreur = "Méthode non autorisée.";
}

// Recharger la liste pour affichage
$listAdherent = afficherListAdherents($connexion);

// Vue de liste (ex: /views/adherents/index.php)
include (__DIR__. '/../views/adherents.php');

/* 
// Variante avec redirection (sans message, car pas de session)
// if ($ok) { header('Location: /index.php?action=adherents&op=index'); exit; }
*/
