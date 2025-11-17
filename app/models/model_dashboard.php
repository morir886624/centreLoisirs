<?php 

function afficherNbrAdherent($connexion) {
    $sql = "SELECT COUNT(numAdherent) AS nbrAdherent FROM Adherents";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result["nbrAdherent"];
}

function afficherNbrActivite($connexion) {
    $sql ="SELECT count(numActivite) AS nbrActivite FROM Activites";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    $totalActivite = $stmt->fetch(PDO::FETCH_ASSOC);
    return $totalActivite["nbrActivite"];
}
function afficherNbrSeance($connexion) {
    $sql = "SELECT COUNT(*) AS nbrSeance
        FROM Seances
        WHERE YEAR(dateDebut) = YEAR(CURDATE())
          AND MONTH(dateDebut) = MONTH(CURDATE())";

    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    $totalSeance = (int)($stmt->fetch(PDO::FETCH_ASSOC)['nbrSeance'] ?? 0);
    return $totalSeance;
}
function afficherRevenu($connexion) {
    $sql ="SELECT SUM(prixUnitaire) AS totalPrix FROM Activites";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    $revenus = $stmt->fetch(PDO::FETCH_ASSOC);
    // Récupérer les Adherents
    return $revenus["totalPrix"];
}
function afficherSeanceCeMois($connexion) {
    $sql = "
        SELECT *
        FROM Seances
        INNER JOIN Activites
        ON Seances.numSeance = Activites.numActivite
        WHERE TIMESTAMP(DATE(Seances.dateDebut)) > NOW() 
        ORDER BY Seances.dateDebut ASC LIMIT 3;";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    $seances = $stmt->fetchAll(PDO::FETCH_ASSOC);
    return $seances;
}







 