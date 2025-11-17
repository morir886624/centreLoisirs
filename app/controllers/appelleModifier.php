<?php
declare(strict_types=1);

/**
 * Contrôleur : Formulaire de modification
 * - Récupère l’ID depuis l’URL (?id=)
 * - Charge l’activité depuis la BDD pour pré-remplir le formulaire
 * - Affiche `views/crudActivites/formModifier.php`
 */

include __DIR__ . '/../../config/connexionBdd.php';
include __DIR__ . '/../models/model_activites.php';

$succes = '';
$erreur = '';
$nomActivite  = '';
$prixUnitaire = '';
$coutUnitaire = '';

// 1) Lire l'ID depuis l’URL
$id = (int)($_GET['id'] ?? 0);

if ($id > 0) {
    // 2) Charger l’activité via une requête préparée (sécurisée)
    $sql = "SELECT * FROM Activites WHERE numActivite = :id";
    $stmt = $connexion->prepare($sql);
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $activite = $stmt->fetch(PDO::FETCH_ASSOC);

    // 3) Si trouvée, pré-remplir les champs ; sinon message d’erreur
    if ($activite) {
        $nomActivite  = (string)$activite['nomActivite'];
        $prixUnitaire = (string)$activite['prixUnitaire'];
        $coutUnitaire = (string)$activite['coutUnitaire'];
    } else {
        $erreur = "Activité introuvable.";
    }
} else {
    $erreur = "Identifiant manquant.";
}

// Afficher la vue de modification (utilise $id, $nomActivite, $prixUnitaire, $coutUnitaire)
include( __DIR__ . '/../views/crudActivites/formModifier.php');