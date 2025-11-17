<?php
declare(strict_types=1);

/**
 * Retourne les séances du mois courant avec:
 *  - la séance (numSeance, dateDebut, heureDebut, numActivite)
 *  - le nom et les prix de l’activité
 *  - la note moyenne (Participe.noteAppreciation)
 *
 */
function seances_du_mois($connexion){
    try {
        $sql = "
            SELECT
                s.`numSeance`,
                s.`dateDebut`,
                s.`heureDebut`,
                s.`numActivite`,
                a.`nomActivite`,
                a.`prixUnitaire`,
                a.`coutUnitaire`,
                ROUND(AVG(p.`noteAppreciation`), 2) AS noteMoyenne
            FROM `Seances` s
            INNER JOIN `Activites` a ON a.`numActivite` = s.`numActivite`
            LEFT JOIN `Participe` p ON p.`numSeance` = s.`numSeance`
            WHERE MONTH(s.`dateDebut`) >= MONTH(CURDATE())
              AND YEAR(s.`dateDebut`) >= YEAR(CURDATE())
            GROUP BY
                s.`numSeance`, s.`dateDebut`, s.`heureDebut`, s.`numActivite`,
                a.`nomActivite`, a.`prixUnitaire`, a.`coutUnitaire`
            ORDER BY s.`dateDebut` ASC, s.`heureDebut` ASC
        ";
        $stmt = $connexion->prepare($sql);
        $stmt->execute();
        $seances = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $seances;
    } catch (PDOException $e) {
        // error_log('[seances_du_mois] '.$e->getMessage());
        return [];
    }
}
/**
 * Recherche de séances par nom d’activité (LIKE).
 * - Trim du critère ; si chaîne vide => [].
 *
 * @return array Liste (peut être vide)
 */
function seance_search(PDO $connexion, string $nom){
    $nom = trim($nom);
    if ($nom === '') {
        return [];
    }   
    try {
        $sql = "
            SELECT
                s.`numSeance`,
                s.`dateDebut`,
                s.`heureDebut`,
                s.`numActivite`,
                a.`nomActivite`,
                a.`prixUnitaire`,
                a.`coutUnitaire`,
                ROUND(AVG(p.`noteAppreciation`), 2) AS noteMoyenne
            FROM `Seances` s
            INNER JOIN `Activites` a ON a.`numActivite` = s.`numActivite`
            LEFT JOIN `Participe` p ON p.`numSeance` = s.`numSeance`
            WHERE a.`nomActivite` LIKE :q
            GROUP BY
                s.`numSeance`, s.`dateDebut`, s.`heureDebut`, s.`numActivite`,
                a.`nomActivite`, a.`prixUnitaire`, a.`coutUnitaire`
            ORDER BY s.`dateDebut` ASC, s.`heureDebut` ASC
        ";
        $stmt = $connexion->prepare($sql);
        $pattern = '%' . $nom . '%';
        $stmt->bindParam(':q', $pattern, PDO::PARAM_STR);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $results ?: [];
    } catch (PDOException $e) {
        // error_log('[seance_search] '.$e->getMessage());
        return [];
    }
}

/**
 * Liste minimale d'activités pour alimenter un <select>.
 */
function activites_list_min(PDO $connexion){
    try {
        $sql = "SELECT numActivite, nomActivite FROM Activites ORDER BY nomActivite ASC";
        $stmt = $connexion->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    } catch (PDOException $e) {
        // error_log('[activites_list_min] '.$e->getMessage());
        return [];
    }
}

/* =========================
   Helpers de validation
   (signatures inchangées)
   ========================= */

/** Vérifie qu'une date est au format YYYY-MM-DD */
function is_valid_date(string $value){
    $d = DateTime::createFromFormat('Y-m-d', $value);
    return $d && $d->format('Y-m-d') === $value;
}

/** Vérifie qu'une heure est au format HH:MM (ex: 09:30) */
function is_valid_time(string $value){
    $value = substr(trim($value), 0, 5); // "HH:MM"
    $d = DateTime::createFromFormat('H:i', $value);
    return $d && $d->format('H:i') === $value;
}

/** Vérifie qu'une activité existe (par son id) */
function activite_exists(PDO $connexion, int $numActivite){
    try {
        $stmt = $connexion->prepare("SELECT 1 FROM Activites WHERE numActivite = :id");
        $stmt->execute([':id' => $numActivite]);
        return (bool)$stmt->fetchColumn();
    } catch (PDOException $e) {
        // error_log('[activite_exists] '.$e->getMessage());
        return false;
    }
}

/**
 * Vérifie si une séance existe déjà pour la même activité à la même date/heure.
 * $heureDebut attendu au format "HH:MM:SS" (format TIME MySQL).
 */
function seance_exists(PDO $connexion, string $dateDebut, string $heureDebut, int $numActivite){
    try {
        $sql = "SELECT 1 FROM Seances 
                WHERE dateDebut = :d AND heureDebut = :h AND numActivite = :a";
        $stmt = $connexion->prepare($sql);
        $stmt->execute([
            ':d' => $dateDebut,
            ':h' => $heureDebut,
            ':a' => $numActivite,
        ]);
        return (bool)$stmt->fetchColumn();
    } catch (PDOException $e) {
        // error_log('[seance_exists] '.$e->getMessage());
        return false;
    }
}

/* =========================
   CRUD Séances
   ========================= */

/**
 * Crée une séance (dateDebut=YYYY-MM-DD, heureDebut=HH:MM, numActivite>0).
 * - Retourne true si OK, false sinon (valeurs invalides/doublon/erreur BDD).
 */
function seance_create(PDO $connexion, string $dateDebut, string $heureDebut, int $numActivite){
    try {
        // Normalisation + validations silencieuses (aucun echo)
        $dateDebut  = trim($dateDebut);
        $heureShort = substr(trim($heureDebut), 0, 5); // "HH:MM"
        if (!is_valid_date($dateDebut))                 { return false; }
        if (!is_valid_time($heureShort))               { return false; }
        if ($numActivite <= 0)                         { return false; }
        if (!activite_exists($connexion, $numActivite)){ return false; }

        // TIME (MySQL) stocké en "HH:MM:SS"
        $heureSQL = $heureShort . ':00';

        // Anti-doublon logique
        if (seance_exists($connexion, $dateDebut, $heureSQL, $numActivite)) {
            return false;
        }

        // Insertion
        $sql = "INSERT INTO Seances (dateDebut, heureDebut, numActivite)
                VALUES (:d, :h, :a)";
        $stmt = $connexion->prepare($sql);
        $stmt->bindParam(':d', $dateDebut, PDO::PARAM_STR);
        $stmt->bindParam(':h', $heureSQL,  PDO::PARAM_STR);
        $stmt->bindParam(':a', $numActivite, PDO::PARAM_INT);

        return $stmt->execute();
    } catch (PDOException $e) {
        // error_log('[seance_create] '.$e->getMessage());
        return false;
    }
}

/**
 * Récupère une séance par son id (avec le nom de l'activité).
 * @return array|null  null si non trouvée
 */
function seance_get(PDO $connexion, int $id){
    try {
        $sql = "SELECT s.numSeance, s.dateDebut, s.heureDebut, s.numActivite, a.nomActivite
                FROM Seances s
                JOIN Activites a ON a.numActivite = s.numActivite
                WHERE s.numSeance = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    } catch (PDOException $e) {
        // error_log('[seance_get] '.$e->getMessage());
        return null;
    }
}

/**
 * Met à jour une séance (id>0, dateDebut=YYYY-MM-DD, heureDebut=HH:MM, numActivite>0).
 * - Retourne true si OK, false sinon (silencieux).
 */

function modification_seance($connexion,$id,$dateDebut,$heureDebut,$numActivite){
    try {
        if ($id <= 0)                                   { return false; }
        if (!is_valid_date($dateDebut))                 { return false; }
        $heureShort = substr(trim($heureDebut), 0, 5);  // HH:MM
        if (!is_valid_time($heureShort))                { return false; }
        if ($numActivite <= 0)                          { return false; }
        if (!activite_exists($connexion, $numActivite)) { return false; }

        $heureSQL = $heureShort . ':00'; // HH:MM:00

        $sql = "UPDATE Seances
                SET dateDebut = :d, heureDebut = :h, numActivite = :a
                WHERE numSeance = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindParam(':d',  $dateDebut);
        $stmt->bindParam(':h',  $heureSQL);
        $stmt->bindParam(':a',  $numActivite);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    } catch (PDOException $e) {
        // error_log('[modification_seance] '.$e->getMessage());
        return false;
    }
}


/**
 * Supprime une séance par son id.
 * - Retourne true si suppression OK, false sinon.
 */
function suppression_seance(PDO $connexion, int $id){
    try {
        $sql = "DELETE FROM Seances WHERE numSeance = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    } catch (PDOException $e) {
        // error_log('[suppression_seance] '.$e->getMessage());
        return false;
    }
}