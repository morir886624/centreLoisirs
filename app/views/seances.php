<?php 
$title = "Séances"; // Titre de la page
ob_start(); // Démarre la temporisation de sortie
?>

<!-- Section principale de gestion des séances -->
<section id="secSeances">
    <h1>Gestion des Séances</h1>

    <!-- Formulaire de recherche et bouton pour ajouter une nouvelle séance -->
    <div class="rechercheButton">
        <form class="recherche" action="/index.php?action=seances&op=recherche" method="POST">
            <!-- Champ de recherche avec valeur persistante -->
            <input class="inputRecherche" type="text" name="nom" id="nom" placeholder="<?= $_POST['nom'] ?? 'Recherche...' ?>">
            <input class="btnRecherche" type="submit" value="Rechercher">
        </form>
        <!-- Lien vers le formulaire de création d'une nouvelle séance -->
        <a class="buttons" href="/index.php?action=seances&op=form">+ Nouvelle séance</a>
    </div>

    <!-- Affichage du tableau des résultats de recherche si disponible -->
    <?php if (!empty($recherche)): ?>
    <table class="tableau">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Date</th>
                <th>Heure</th>
                <th>N.apprècition</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($recherche as $r): ?>
                <tr>
                    <!-- Affichage des données de la séance -->
                    <td><?= htmlspecialchars((string)$r['numSeance']) ?></td>
                    <td><?= htmlspecialchars($r['nomActivite'] ?? '') ?></td>
                    <td><?= htmlspecialchars((string)($r['dateDebut'] ?? '')) ?></td>
                    <td><?= htmlspecialchars($r['heureDebut'] ?? '') ?></td>
                    <td><?= htmlspecialchars($r['noteMoyenne'] ?? '') ?></td>
                    <!-- Icônes d'action : modifier et supprimer -->
                    <td class="actionIcons">
                        <!-- Lien vers le formulaire de modification -->
                        <a href="/index.php?action=seances&op=formModifier&id=<?= htmlspecialchars($r['numSeance'] ?? '') ?>">
                            <i class="fa-solid icons fa-pen-to-square fa-xl"></i>
                        </a>

                        <!-- Formulaire de suppression -->
                        <div class="activite-row">
                            <form class="confirm-delete" action="/index.php?action=seances&op=suppression" method="POST" aria-label="Supprimer <?= htmlspecialchars($r['nomActivite'] ?? 'Séance') ?>">
                                <input type="hidden" name="id" id="id" value="<?= (int)$r['numSeance'] ?>">
                                <!-- Nom de l'activité pour confirmation -->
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
</section>

<!-- Section d'affichage des séances existantes -->
<section id="seances">
    <?php foreach ($seances as $seance): ?>
    <div class="packSeances">
        <!-- Titre de l'activité -->
        <h2><?= htmlspecialchars($seance['nomActivite']) ?></h2>
        <div>
            <!-- Informations sur la séance -->
            <p>Date : <span><?= htmlspecialchars($seance['dateDebut']) ?></span></p>
            <p>Heure : <span><?= htmlspecialchars(substr((string)$seance['heureDebut'], 0, 5)) ?></span></p>
            <p>N.appréciation :
                <?php if ($seance['noteMoyenne'] !== null): ?>
                <span><?= number_format((float)$seance['noteMoyenne'], 2, ',', ' ') ?>/5</span>
                <?php else: ?>
                <span>Aucune note encore</span>
                <?php endif; ?>
            </p>
        </div>

        <!-- Actions : modifier ou supprimer la séance -->
        <div class="supprimerModifier">
            <a href="/index.php?action=seances&op=formModifier&id=<?= htmlspecialchars($seance['numSeance'] ?? '') ?>">
                <i class="fa-solid icons fa-pen-to-square fa-xl"></i>
            </a>
            <div class="activite-row">
                <form class="confirm-delete" action="/index.php?action=seances&op=suppression" method="POST" aria-label="Supprimer <?= htmlspecialchars($a['nomActivite'] ?? 'l\'activité') ?>">
                    <input type="hidden" name="id" id="id" value="<?= (int)$seance['numSeance'] ?>">
                    <!-- Nom de l'activité pour confirmation -->
                    <input type="hidden" name="nomActivite" value="<?= htmlspecialchars($seance['nomActivite'] ?? '') ?>">
                    <button class="btnSupprimerActivite" type="submit" title="Supprimer">
                        <i class="fa-solid icons fa-trash fa-xl" aria-hidden="true"></i>
                        <span class="sr-only">Supprimer <?= htmlspecialchars($seance['nomActivite'] ?? '') ?></span>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</section>

<?php
// Fin de la temporisation et inclusion du layout principal
$content = ob_get_clean();
include (__DIR__.'/../views/layouts/layout.php');
?>