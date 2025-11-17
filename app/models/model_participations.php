<?php
declare(strict_types=1);

/**
 * Liste toutes les participations avec infos utiles (nom adhérent, séance, activité).
 */
function participation_all($connexion){
    try {
        $sql = "
            SELECT
                p.numAdherent,
                p.numSeance,
                p.noteAppreciation,
                a.nom               AS nomAdherent,
                s.dateDebut,
                s.heureDebut,
                act.nomActivite
            FROM Participe p
            INNER JOIN Adherents a    ON a.numAdherent  = p.numAdherent
            INNER JOIN Seances s      ON s.numSeance    = p.numSeance
            INNER JOIN Activites act  ON act.numActivite = s.numActivite
            ORDER BY s.dateDebut DESC, s.heureDebut DESC, a.nom ASC
        ";
        $stmt = $connexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    } catch (PDOException $e) {
        // error_log('[participation_all] '.$e->getMessage());
        return [];
    }
}

/**
 * Liste minimale des adhérents pour un <select>.
 */
function liste_adherents(PDO $connexion){
    try {
        $sql = "SELECT numAdherent, nom FROM Adherents ORDER BY nom ASC";
        $stmt = $connexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    } catch (PDOException $e) {
        // error_log('[liste_adherents] '.$e->getMessage());
        return [];
    }
}

/**
 * Liste minimale des séances pour un <select>.
 */
function liste_seances(PDO $connexion){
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
            WHERE s.`dateDebut` >= DATE_FORMAT(CURDATE(), '%Y-%m-01')
            GROUP BY
                s.`numSeance`, s.`dateDebut`, s.`heureDebut`, s.`numActivite`,
                a.`nomActivite`, a.`prixUnitaire`, a.`coutUnitaire`
            ORDER BY s.`dateDebut` ASC, s.`heureDebut` ASC
        ";
        $stmt = $connexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    } catch (PDOException $e) {
        // error_log('[liste_seances] '.$e->getMessage());
        return [];
    }
}

/**
 * Créer une participation (clé composite).
 * - $numAdherent > 0, $numSeance > 0
 * - $noteAppreciation nullable (0..5 ou null)
 */
function creation_participe(PDO $connexion, int $numAdherent, int $numSeance, ?int $noteAppreciation){
    if ($numAdherent <= 0 || $numSeance <= 0) {
        return false;
    }
    try {
        $sql = "INSERT INTO Participe (numAdherent, numSeance, noteAppreciation)
                VALUES (:adherent, :seance, :note)";
        $stmt = $connexion->prepare($sql);

        // Binds : note peut être NULL -> bindValue avec PDO::PARAM_NULL si null
        $stmt->bindParam(':adherent', $numAdherent, PDO::PARAM_INT);
        $stmt->bindParam(':seance',   $numSeance,   PDO::PARAM_INT);

        if ($noteAppreciation === null) {
            $stmt->bindValue(':note', null, PDO::PARAM_NULL);
        } else {
            $note = (int)$noteAppreciation;
            $stmt->bindValue(':note', $note, PDO::PARAM_INT);
        }

        return $stmt->execute();
    } catch (PDOException $e) {
        // error_log('[creation_participe] '.$e->getMessage());
        return false;
    }
}

/**
 * Récupérer une participation (clé composite).
 */
function participe_get(PDO $connexion, int $numAdherent, int $numSeance){
    try {
        $sql = "SELECT p.numAdherent, p.numSeance, p.noteAppreciation,
                       a.nom AS nomAdherent,
                       s.dateDebut AS dateSeance
                FROM Participe p
                JOIN Adherents a ON a.numAdherent = p.numAdherent
                JOIN Seances s   ON s.numSeance   = p.numSeance
                WHERE p.numAdherent = :adherent AND p.numSeance = :seance";
        $stmt = $connexion->prepare($sql);
        $stmt->bindParam(':adherent', $numAdherent, PDO::PARAM_INT);
        $stmt->bindParam(':seance',   $numSeance,   PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    } catch (PDOException $e) {
        // error_log('[participe_get] '.$e->getMessage());
        return null;
    }
}

/**
 * Mettre à jour une participation.
 * - Cible via (oldNumAdherent, oldNumSeance)
 * - Écrit (newNumAdherent, newNumSeance, noteAppreciation nullable)
 * - Retourne true si OK, false sinon (conflit PK/FK 23000, erreur BDD, etc.)
 */
function participe_update(
    PDO $connexion,
    int $oldNumAdherent,
    int $oldNumSeance,
    int $newNumAdherent,
    int $newNumSeance,
    ?int $noteAppreciation
): bool {
    if ($oldNumAdherent <= 0 || $oldNumSeance <= 0 || $newNumAdherent <= 0 || $newNumSeance <= 0) {
        return false;
    }

    try {
        $sql = "UPDATE Participe
                SET numAdherent = :newAdh,
                    numSeance   = :newSea,
                    noteAppreciation = :note
                WHERE numAdherent = :oldAdh AND numSeance = :oldSea";
        $stmt = $connexion->prepare($sql);

        // WHERE (anciennes clés)
        $stmt->bindParam(':oldAdh', $oldNumAdherent, PDO::PARAM_INT);
        $stmt->bindParam(':oldSea', $oldNumSeance,   PDO::PARAM_INT);

        // SET (nouvelles valeurs)
        $stmt->bindParam(':newAdh', $newNumAdherent, PDO::PARAM_INT);
        $stmt->bindParam(':newSea', $newNumSeance,   PDO::PARAM_INT);

        // Note : nullable => bindValue (pour pouvoir passer PDO::PARAM_NULL)
        if ($noteAppreciation === null || $noteAppreciation === '') {
            $stmt->bindValue(':note', null, PDO::PARAM_NULL);
        } else {
            $note = (int)$noteAppreciation;
            $stmt->bindValue(':note', $note, PDO::PARAM_INT);
        }

        return $stmt->execute();
    } catch (PDOException $e) {
        // error_log('[participe_update] '.$e->getMessage());
        return false;
    }
}

/**
 * Supprimer une participation (clé composite).
 */
function suppression_participe(PDO $connexion, int $numAdherent, int $numSeance): bool {
    try {
        $sql = "DELETE FROM Participe WHERE numAdherent = :adh AND numSeance = :sea";
        $stmt = $connexion->prepare($sql);
        $stmt->bindParam(':adh', $numAdherent, PDO::PARAM_INT);
        $stmt->bindParam(':sea', $numSeance, PDO::PARAM_INT);
        return $stmt->execute();
    } catch (PDOException $e) {
        // error_log('[suppression_participe] '.$e->getMessage());
        return false;
    }
}