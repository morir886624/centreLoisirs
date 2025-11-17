<?php
declare(strict_types=1);

/**
 * Afficher toutes les activités.
 * - Retourne un tableau associatif (peut être vide).
 * - Aucune sortie (echo) : en cas d'erreur, on renvoie [].
 */

function afficherActivites(PDO $connexion): array {
    try {
        // NOTE: En prod, il est plus propre de lister les colonnes plutôt que SELECT *.
        $sql = "SELECT * FROM Activites ORDER BY nomActivite ASC";
        $stmt = $connexion->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // error_log('[afficherActivites] PDO '.$e->getCode().' : '.$e->getMessage());
        return [];
    }
}

/**
 * Recherche par nom (LIKE).
 * - Trim du critère ; si chaîne vide => [].
 * - % et _ sont des jokers (si tu veux un LIKE littéral, pense à échapper).
 */
function activite_search(PDO $connexion, string $nom): array {
    try {
        $nom = trim($nom);
        if ($nom === '') {
            return [];
        }

        $sql = "SELECT * FROM Activites WHERE nomActivite LIKE :q ORDER BY nomActivite ASC";
        $stmt = $connexion->prepare($sql);

        $pattern = '%' . $nom . '%';
        $stmt->bindParam(':q', $pattern, PDO::PARAM_STR);

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // error_log('[activite_search] PDO '.$e->getCode().' : '.$e->getMessage());
        return [];
    }
}

/**
 * Créer une activité.
 * - Retourne true si INSERT OK, false sinon.
 * - Pas de echo : les messages sont gérés côté contrôleur/vue.
 */
function creation_activite(PDO $connexion, string $nomActivite, float $coutUnitaire, float $prixUnitaire): bool {
    try {
        $sql = "INSERT INTO Activites (nomActivite, coutUnitaire, prixUnitaire)
                VALUES (:nomActivite, :coutUnitaire, :prixUnitaire)";
        $stmt = $connexion->prepare($sql);

        // Pas de type FLOAT en PDO -> passer en string (PARAM_STR) pour les décimaux
        $stmt->bindParam(':nomActivite',  $nomActivite,  PDO::PARAM_STR);
        $stmt->bindValue(':coutUnitaire', (string)$coutUnitaire, PDO::PARAM_STR);
        $stmt->bindValue(':prixUnitaire', (string)$prixUnitaire, PDO::PARAM_STR);

        return $stmt->execute();
    } catch (PDOException $e) {
        // 23000 = contraintes (UNIQUE/FK) selon ton schéma
        // error_log('[creation_activite] PDO '.$e->getCode().' : '.$e->getMessage());
        return false;
    }
}

/**
 * Modifier une activité.
 * - Retourne true si UPDATE exécuté (même si 0 ligne modifiée lorsque données identiques).
 */
function modifier_activite(PDO $connexion, int $id, string $nomActivite, float $coutUnitaire, float $prixUnitaire): bool {
    try {
        $sql = "UPDATE Activites
                SET nomActivite = :nomActivite,
                    coutUnitaire = :coutUnitaire,
                    prixUnitaire = :prixUnitaire
                WHERE numActivite = :id";
        $stmt = $connexion->prepare($sql);

        $stmt->bindParam(':id',           $id,           PDO::PARAM_INT);
        $stmt->bindParam(':nomActivite',  $nomActivite,  PDO::PARAM_STR);
        $stmt->bindValue(':coutUnitaire', (string)$coutUnitaire, PDO::PARAM_STR);
        $stmt->bindValue(':prixUnitaire', (string)$prixUnitaire, PDO::PARAM_STR);

        return $stmt->execute();
    } catch (PDOException $e) {
        // error_log('[modifier_activite] PDO '.$e->getCode().' : '.$e->getMessage());
        return false;
    }
}

/**
 * Supprimer une activité.
 * - Retourne true si DELETE OK, false sinon.
 * - Si des séances référencent l'activité (FK), InnoDB peut bloquer (23000) -> false.
 */
function supprimer_activite(PDO $connexion, int $id): bool {
    try {
        $sql = "DELETE FROM Activites WHERE numActivite = :id";
        $stmt = $connexion->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    } catch (PDOException $e) {
        // error_log('[supprimer_activite] PDO '.$e->getCode().' : '.$e->getMessage());
        return false;
    }
}