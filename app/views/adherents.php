<?php 
$title = "Adhérents"; // Titre de la page
ob_start(); // Démarre la temporisation de sortie pour capturer le contenu HTML
?>

<!-- Section d'en-tête pour la gestion des adhérents -->
<section id="secHeroAdherents">
    <h1>Gestion des Adhérents</h1>

    <!-- Formulaire de recherche et bouton d'ajout -->
    <div class="rechercheButton">
        <form class="recherche" action="/index.php?action=adherents&op=recherche" method="POST">
            <!-- Champ de recherche avec valeur persistante -->
            <input class="inputRecherche" type="text" name="nom" id="nom" placeholder="<?= $_POST['nom'] ?? 'Recherche...' ?>">
            <input class="btnRecherche" type="submit" value="Rechercher">
        </form>
        <!-- Lien vers le formulaire de création d'un nouvel adhérent -->
        <a class="buttons" href="/index.php?action=adherents&op=form">+ Nouvelle adherent</a>
    </div>

    <!-- Affichage des résultats de recherche si disponibles -->
    <?php if (!empty($recherche)): ?>
    <table class="tableau">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Âge</th>
                <th>Adresse</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recherche as $r): ?>
                <tr>
                    <!-- Données de l'adhérent -->
                    <td><?= htmlspecialchars((string)$r['id']) ?></td>
                    <td><?= htmlspecialchars($r['nom'] ?? '') ?></td>
                    <td><?= htmlspecialchars((string)($r['age'] ?? '')) ?> ans</td>
                    <td><?= htmlspecialchars($r['adresse'] ?? '') ?></td>

                    <!-- Actions : modifier et supprimer -->
                    <td class="actionIcons">
                        <!-- Lien vers le formulaire de modification -->
                        <a href="/index.php?action=adherents&op=formModifier&id=<?= htmlspecialchars($r['id'] ?? '') ?>">
                            <i class="fa-solid icons fa-pen-to-square fa-xl"></i>
                        </a>

                        <!-- Formulaire de suppression -->
                        <div class="activite-row">
                            <form class="confirm-delete" action="/index.php?action=adherents&op=suppression" method="POST" aria-label="Supprimer <?= htmlspecialchars($r['nomActivite'] ?? 'l\'activité') ?>">
                                <input type="hidden" name="id" id="id" value="<?= (int)$r['id'] ?>">
                                <!-- Nom pour affichage dans la confirmation -->
                                <input type="hidden" name="nomActivite" value="<?= htmlspecialchars($r['nom'] ?? '') ?>">
                                <button class="btnSupprimerActivite" type="submit" title="Supprimer">
                                    <i class="fa-solid icons fa-trash fa-xl" aria-hidden="true"></i>
                                    <span class="sr-only">Supprimer <?= htmlspecialchars($r['nom'] ?? '') ?></span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
    <hr>
</section>

<!-- Section d'affichage de la liste complète des adhérents -->
<section id="listAdherents">
    <table class="tableau">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Âge</th>
                <th>Adresse</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($listAdherent as $a): ?>
            <tr>
                <!-- Données de l'adhérent -->
                <td><?= htmlspecialchars((string)$a['id']) ?></td>
                <td><?= htmlspecialchars($a['nom'] ?? '') ?></td>
                <td><?= htmlspecialchars((string)($a['age'] ?? '')) ?> ans</td>
                <td><?= htmlspecialchars($a['adresse'] ?? '') ?></td>

                <!-- Actions : modifier et supprimer -->
                <td class="actionIcons">
                    <!-- Lien vers le formulaire de modification -->
                    <a href="/index.php?action=adherents&op=formModifier&id=<?= htmlspecialchars($a['id'] ?? '') ?>">
                        <i class="fa-solid icons fa-pen-to-square fa-xl"></i>
                    </a>

                    <!-- Formulaire de suppression -->
                    <div class="activite-row">
                        <form class="confirm-delete" action="/index.php?action=adherents&op=suppression" method="POST" aria-label="Supprimer <?= htmlspecialchars($a['nomActivite'] ?? 'l\'activité') ?>">
                            <input type="hidden" name="id" id="id" value="<?= (int)$a['id'] ?>">
                            <!-- Nom pour affichage dans la confirmation -->
                            <input type="hidden" name="nomActivite" value="<?= htmlspecialchars($a['nom'] ?? '') ?>">
                            <button class="btnSupprimerActivite" type="submit" title="Supprimer">
                                <i class="fa-solid icons fa-trash fa-xl" aria-hidden="true"></i>
                                <span class="sr-only">Supprimer <?= htmlspecialchars($a['nom'] ?? '') ?></span>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>

<?php
// Récupère le contenu HTML généré et l’inclut dans le layout principal
$content = ob_get_clean();
include (__DIR__.'/../views/layouts/layout.php');
?>