<?php
declare(strict_types=1);

/**
 * Traitement de création (POST)
 * - Valide les champs
 * - Appelle creation_adherent(...)
 * - Prépare $succes / $erreur + $old
 * - Réaffiche le formulaire
 */

require_once __DIR__ . '/../../config/connexionBdd.php';
require_once __DIR__ . '/../models/model_adherents.php';

$succes = '';
$erreur = '';
$old = [
    'nom'          => '',
    'adresse'      => '',
    'codePostal'   => '',
    'ville'        => '',
    'dateNaissance'=> '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1) Lire et nettoyer
    $data = [
        'nom'           => trim((string)($_POST['nom'] ?? '')),
        'adresse'       => trim((string)($_POST['adresse'] ?? '')),
        'codePostal'    => trim((string)($_POST['codePostal'] ?? '')),
        'ville'         => trim((string)($_POST['ville'] ?? '')),
        'dateNaissance' => trim((string)($_POST['dateNaissance'] ?? '')),
    ];
    $old = $data; // garder les valeurs si erreur

    // 2) Validations simples (tu peux adapter)
    $invalid =
        $data['nom'] === '' ||
        $data['adresse'] === '' ||
        $data['codePostal'] === '' ||
        $data['ville'] === '' ||
        $data['dateNaissance'] === '' ||
        !preg_match('/^\d{5}$/', $data['codePostal']) ||     // 5 chiffres en France
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data['dateNaissance']); // YYYY-MM-DD

    if ($invalid) {
        $erreur = "Champs invalides. Vérifie le code postal (5 chiffres) et la date (YYYY-MM-DD).";
    } else {
        // 3) Insertion via le modèle
        $ok = creation_adherent($connexion, $data);
        if ($ok) {
            $succes = "Adhérent ajouté avec succès !";
            // Réinitialiser les champs après succès
            $old = ['nom'=>'','adresse'=>'','codePostal'=>'','ville'=>'','dateNaissance'=>''];
        } else {
            $erreur = "Erreur lors de l'ajout (doublon ou BDD).";
        }
    }
}

// 4) Ré-afficher la vue formulaire
include __DIR__ . '/../views/crudAdherents/formCreation.php';