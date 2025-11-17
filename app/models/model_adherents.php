<?php
declare(strict_types=1);

/**
 * Liste des adhérents avec:
 *  - id (numAdherent)
 *  - nom
 *  - age (calculé)
 *  - adresse formatée (adresse, codePostal, ville)
 *
 * @return array Liste (peut être vide)
 */
function afficherListAdherents(PDO $connexion){
    try {
        $sql = "
            SELECT
                a.`numAdherent` AS id,
                a.`nom`,
                TIMESTAMPDIFF(YEAR, a.`dateNaissance`, CURDATE()) AS age,
                CONCAT(a.`adresse`, ', ', a.`codePostal`, ' ', a.`ville`) AS adresse
            FROM `Adherents` a
            ORDER BY id ASC
        ";
        $stmt = $connexion->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Optionnel en dev: error_log('[afficherListAdherents] '.$e->getMessage());
        return [];
    }
}

/**
 * Récupérer un adhérent par son ID.
 *
 * @param int $id
 * @return array|null  null si non trouvé
 */
function afficherListAdherentsId(PDO $connexion, int $id): ?array {
    try {
        $sql = "
            SELECT numAdherent, nom, adresse, codePostal, ville, dateNaissance
            FROM Adherents
            WHERE numAdherent = :id
        ";
        $stmt = $connexion->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    } catch (PDOException $e) {
        // error_log('[afficherListAdherentsId] '.$e->getMessage());
        return null;
    }
}

/**
 * Recherche par nom (LIKE).
 * - Trim du critère ; si chaîne vide => [].
 * - % et _ sont des jokers (si tu veux un LIKE littéral, pense à échapper).
 */
function adherent_search(PDO $connexion, string $nom): array {
    try {
        $nom = trim($nom);
        if ($nom === '') {
            return [];
        }

        $sql = "SELECT
                a.`numAdherent` AS id,
                a.`nom`,
                TIMESTAMPDIFF(YEAR, a.`dateNaissance`, CURDATE()) AS age,
                CONCAT(a.`adresse`, ', ', a.`codePostal`, ' ', a.`ville`) AS adresse
            FROM `Adherents` a
            WHERE a.`nom` LIKE :q ORDER BY nom ASC";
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
 * Créer un adhérent.
 * - $data attend: nom, adresse, codePostal, ville, dateNaissance (YYYY-MM-DD).
 * - Retourne true si insertion OK, false sinon.
 */
function creation_adherent(PDO $connexion, array $data): bool {
    try {
        $sql = "INSERT INTO Adherents (nom, adresse, codePostal, ville, dateNaissance)
                VALUES (:nom, :adresse, :codePostal, :ville, :dateNaissance)";
        $stmt = $connexion->prepare($sql);

        // Préparation des variables locales pour bindParam (références)
        $nom           = (string)($data['nom'] ?? '');
        $adresse       = (string)($data['adresse'] ?? '');
        $codePostalStr = (string)($data['codePostal'] ?? ''); // garder en string pour préserver 0 à gauche
        $ville         = (string)($data['ville'] ?? '');
        $dateNaissance = (string)($data['dateNaissance'] ?? '');

        $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindParam(':adresse', $adresse, PDO::PARAM_STR);
        $stmt->bindParam(':codePostal', $codePostalStr, PDO::PARAM_STR);
        $stmt->bindParam(':ville', $ville, PDO::PARAM_STR);
        $stmt->bindParam(':dateNaissance', $dateNaissance, PDO::PARAM_STR);

        return $stmt->execute();
    } catch (PDOException $e) {
        // error_log('[creation_adherent] '.$e->getMessage());
        return false;
    }
}

/**
 * Modifier un adhérent.
 * - Retourne true si UPDATE exécuté (même si 0 ligne modifiée quand données identiques).
 */
function modifier_adherent(
    PDO $connexion,
    int $id,
    string $nom,
    string $adresse,
    string $codePostal,
    string $ville,
    string $dateNaissance
): bool {
    try {
        $sql = "UPDATE Adherents
                SET nom = :nom,
                    adresse = :adresse,
                    codePostal = :codePostal,
                    ville = :ville,
                    dateNaissance = :dateNaissance
                WHERE numAdherent = :id";
        $stmt = $connexion->prepare($sql);

        // Variables locales pour bindParam
        $idLocal          = $id;
        $nomLocal         = $nom;
        $adresseLocal     = $adresse;
        $codePostalLocal  = (string)$codePostal; // string pour conserver les zéros éventuels
        $villeLocal       = $ville;
        $dateNaissLocal   = $dateNaissance;

        $stmt->bindParam(':id', $idLocal, PDO::PARAM_INT);
        $stmt->bindParam(':nom', $nomLocal, PDO::PARAM_STR);
        $stmt->bindParam(':adresse', $adresseLocal, PDO::PARAM_STR);
        $stmt->bindParam(':codePostal', $codePostalLocal, PDO::PARAM_STR);
        $stmt->bindParam(':ville', $villeLocal, PDO::PARAM_STR);
        $stmt->bindParam(':dateNaissance', $dateNaissLocal, PDO::PARAM_STR);

        return $stmt->execute();
    } catch (PDOException $e) {
        // error_log('[modifier_adherent] '.$e->getMessage());
        return false;
    }
}

/**
 * Supprimer un adhérent.
 * - Retourne true si suppression OK, false sinon.
 * - Si l'adhérent est référencé (ex: Participe), MySQL peut bloquer (23000).
 */
function supprimerAdherent(PDO $connexion, int $id): bool {
    try {
        $sql = "DELETE FROM Adherents WHERE numAdherent = :id";
        $stmt = $connexion->prepare($sql);

        $idLocal = $id;
        $stmt->bindParam(':id', $idLocal, PDO::PARAM_INT);

        return $stmt->execute();
    } catch (PDOException $e) {
        // error_log('[supprimerAdherent] '.$e->getMessage());
        return false;
    }
}
