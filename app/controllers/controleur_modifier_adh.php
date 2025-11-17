<?php
declare(strict_types=1);

/**
 * Traitement de mise à jour (POST)
 * - Valide les champs
 * - Appelle modifier_adherent(...)
 * - Prépare $succes / $erreur
 * - Réaffiche le formulaire pré-rempli
 */

require_once __DIR__ . '/../../config/connexionBdd.php';
require_once __DIR__ . '/../models/model_adherents.php';

$succes = '';
$erreur = '';
$adherent = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) Lire et valider
    $id            = (int)($_POST['id'] ?? 0);
    $nom           = trim((string)($_POST['nom'] ?? ''));
    $adresse       = trim((string)($_POST['adresse'] ?? ''));
    $codePostal    = trim((string)($_POST['codePostal'] ?? ''));
    $ville         = trim((string)($_POST['ville'] ?? ''));
    $dateNaissance = trim((string)($_POST['dateNaissance'] ?? ''));

    $invalid =
        $id <= 0 ||
        $nom === '' || $adresse === '' || $codePostal === '' || $ville === '' || $dateNaissance === '' ||
        !preg_match('/^\d{5}$/', $codePostal) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateNaissance);

    if ($invalid) {
        $erreur = "Champs invalides.";
        // Charger l'adhérent pour réafficher le formulaire
        if ($id > 0) { $adherent = afficherListAdherentsId($connexion, $id); }
    } else {
        // 2) Update
        $ok = modifier_adherent($connexion, $id, $nom, $adresse, $codePostal, $ville, $dateNaissance);
        if ($ok) {
            $succes = "Adhérent mis à jour.";
        } else {
            $erreur = "Mise à jour impossible (introuvable ou identique).";
        }
        // 3) Recharger l'adhérent (valeurs à jour pour le formulaire)
        $adherent = afficherListAdherentsId($connexion, $id);
    }
} else {
    $erreur = "Méthode non autorisée.";
}

// Vue
include __DIR__ . '/../views/crudAdherents/formModifier.php';