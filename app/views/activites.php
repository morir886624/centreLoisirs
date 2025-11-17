<?php 
$title = "Activites"; // Titre de la page
ob_start(); // Démarre la temporisation de sortie pour capturer le contenu HTML
?>

<!-- Section principale de gestion des activités -->
<section id="secActivite">
    <h1>Gestion des Activités</h1>

    <!-- Formulaire de recherche et bouton d'ajout -->
    <div class="rechercheButton">
        <form class="recherche" action="/index.php?action=activites&op=recherche" method="POST">
            <!-- Champ de recherche avec valeur persistante -->
            <input class="inputRecherche" type="text" name="nom" id="nom" placeholder="<?= $_POST['nom'] ?? 'Recherche...' ?>">
            <input class="btnRecherche" type="submit" value="Rechercher">
        </form>

        <!-- Lien vers le formulaire de création d'une nouvelle activité -->
        <a class="buttons" href="/index.php?action=activites&op=form">+ Nouvelle Activité</a>
    </div>

    <!-- Affichage des résultats de recherche si disponibles -->
    <?php if (!empty($recherche)): ?>
    <table class="tableau">
        <thead>
            <tr>
                <th>Id activité</th>
                <th>Nom de l’activité</th>
                <th>Prix unitaire (€)</th>
                <th>Coût unitaire (€)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recherche as $r): ?>
                <tr>
                    <!-- Données de l'activité -->
                    <td><?= htmlspecialchars((string)$r['numActivite']) ?></td>
                    <td><?= htmlspecialchars($r['nomActivite']) ?></td>
                    <td><?= number_format((float)$r['prixUnitaire'], 2, ',', ' ') ?></td>
                    <td><?= number_format((float)$r['coutUnitaire'], 2, ',', ' ') ?></td>
                    <td>
                                            <!-- Lien vers le formulaire de modification avec données préremplies -->
                    <a href="/index.php?action=activites&op=formModifier&id=<?= urlencode($r['numActivite']) ?>&nomActivite=<?= urlencode($r['nomActivite']) ?>&prixUnitaire=<?= urlencode($r['prixUnitaire']) ?>&coutUnitaire=<?= urlencode($r['coutUnitaire']) ?>">
                        <i class="fa-solid icons fa-pen-to-square fa-xl"></i>
                    </a>
                    <!-- Formulaire de suppression -->
                    <div class="activite-row">
                        <form class="confirm-delete" action="/index.php?action=activites&op=suppression" method="POST" aria-label="Supprimer <?= htmlspecialchars($r['nomActivite'] ?? 'l\'activité') ?>">
                            <input type="hidden" name="id" id="id" value="<?= (int)$r['numActivite'] ?>">
                            <!-- Nom pour affichage dans la confirmation -->
                            <input type="hidden" name="nomActivite" value="<?= htmlspecialchars($r['nomActivite'] ?? '') ?>">
                            <button class="btnSupprimerActivite" type="submit" title="Supprimer">
                                <i class="fa-solid icons fa-trash fa-xl" aria-hidden="true"></i>
                                <span class="sr-only">Supprimer <?= htmlspecialchars($r['nomActivite'] ?? '') ?></span>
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

    <!-- Section d'affichage des activités existantes -->
    <section>
    <div class="containActivite">

        <!-- Vérifie si le tableau $activites est vide -->
        <?php if (empty($activites)): ?>
            <p>Aucune activité disponible.</p>
        <?php else: ?>
          <?php foreach ($activites as $activite): ?>
            <div class="packActivite">
                <!-- Titre de l'activité -->
                <h2><?= htmlspecialchars($activite['nomActivite']) ?></h2>
                <div>
                    <!-- Informations tarifaires -->
                    <p>Prix Unitaire : <?= number_format($activite['prixUnitaire'], 2, ',', ' ') ?> €</p>
                    <p>Coût Unitaire : <?= number_format($activite['coutUnitaire'], 2, ',', ' ') ?> €</p>
                </div>

                <!-- Actions : modifier ou supprimer -->
                <div class="supprimerModifier">
                    <!-- Lien vers le formulaire de modification avec données préremplies -->
                    <a href="/index.php?action=activites&op=formModifier&id=<?= urlencode($activite['numActivite']) ?>&nomActivite=<?= urlencode($activite['nomActivite']) ?>&prixUnitaire=<?= urlencode($activite['prixUnitaire']) ?>&coutUnitaire=<?= urlencode($activite['coutUnitaire']) ?>">
                        <i class="fa-solid icons fa-pen-to-square fa-xl"></i>
                    </a>

                    <!-- Formulaire de suppression -->
                    <div class="activite-row">
                        <form class="confirm-delete" action="/index.php?action=activites&op=suppression" method="POST" aria-label="Supprimer <?= htmlspecialchars($activite['nomActivite'] ?? 'l\'activité') ?>">
                            <input type="hidden" name="id" id="id" value="<?= (int)$activite['numActivite'] ?>">
                            <!-- Nom pour affichage dans la confirmation -->
                            <input type="hidden" name="nomActivite" value="<?= htmlspecialchars($activite['nomActivite'] ?? '') ?>">
                            <button class="btnSupprimerActivite" type="submit" title="Supprimer">
                                <i class="fa-solid icons fa-trash fa-xl" aria-hidden="true"></i>
                                <span class="sr-only">Supprimer <?= htmlspecialchars($activite['nomActivite'] ?? '') ?></span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    </section>
    <?php endif; ?>
</section>

<?php
// Récupère le contenu HTML généré et l’inclut dans le layout principal
$content = ob_get_clean();
include (__DIR__.'/../views/layouts/layout.php');
?>