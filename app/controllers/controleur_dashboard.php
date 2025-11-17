<?php 
include(__DIR__. "/../../config/connexionBdd.php"); 
include(__DIR__. "/../models/model_dashboard.php"); 


// $connexion = getConnexion(); // Fonction qui retourne l'objet PDO

$nbrAdherent = afficherNbrAdherent($connexion);
$totalActivite = afficherNbrActivite($connexion);
$totalSeance = afficherNbrSeance($connexion);
$totalSeance = afficherNbrSeance($connexion);
$revenus = afficherRevenu($connexion);

$seances = afficherSeanceCeMois($connexion);
include (__DIR__. '/../views/dashBoard.php');