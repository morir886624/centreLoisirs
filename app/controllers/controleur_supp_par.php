<?php
include(__DIR__ . "/../../config/connexionBdd.php");
include(__DIR__ . "/../models/model_participations.php");
$succes = '';
$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_GET['op'] ?? '') === 'suppression') {
    $numAdherent = (int)($_POST['numAdherent'] ?? 0);
    $numSeance   = (int)($_POST['numSeance'] ?? 0);

    if ($numAdherent > 0 && $numSeance > 0 && suppression_participe($connexion, $numAdherent, $numSeance)) {
        $succes = 'Participation supprimée avec succès.';
    } else {
        $errors = 'Erreur lors de la suppression.';
    }

$participations = participation_all($connexion);
    // Recharge la liste
include __DIR__ . '/../views/participation.php';
}