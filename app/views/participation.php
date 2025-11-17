<?php 
$title = "Participations"; // Titre de la page
ob_start(); // Démarre la temporisation de sortie pour capturer le contenu HTML
?>

<!-- Section d'en-tête pour la gestion des participations -->
<section id="secHeroParticipe">
    <h1>Gestion des Participations</h1>

    <!-- Formulaire de recherche et bouton d'ajout -->
    <div class="rechercheButton">
        <form class="recherche" action="" method="">
            <!-- Champ de recherche -->
            <input class="inputRecherche" type="text" name="nom" id="nom" placeholder="Recherche...">
            <!-- Bouton de soumission -->
            <input class="btnRecherche" type="submit" value="Rechercher">
        </form>
        <!-- Lien vers le formulaire de création d'une nouvelle participation -->
        <a class="buttons" href="/index.php?action=participes&op=form">+ Nouvelle participe</a>
    </div>
    <hr>
</section>

<!-- Section d'affichage des participations -->
<section id="secParticipation">
<table class="tableau">
  <thead>
    <tr>
      <th>Adhérent (ID)</th>
      <th>Activité / Séance</th>
      <th>Date</th>
      <th>Heure</th>
      <th>Note</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
  <!-- Boucle sur les participations -->
  <?php foreach ($participations as $p): ?>
    <tr>
      <!-- Affichage du nom et ID de l'adhérent -->
      <td><?= htmlspecialchars($p['nomAdherent']) ?> (<?= (int)$p['numAdherent'] ?>)</td>
      <!-- Affichage du nom de l'activité et numéro de séance -->
      <td><?= htmlspecialchars($p['nomActivite']) ?> — #<?= (int)$p['numSeance'] ?></td>
      <!-- Affichage de la date au format français -->
      <td><?= htmlspecialchars((new DateTime($p['dateDebut']))->format('d/m/Y')) ?></td>
      <!-- Affichage de l'heure (HH:MM) -->
      <td><?= htmlspecialchars(substr((string)$p['heureDebut'],0,5)) ?></td>
      <!-- Affichage de la note d'appréciation -->
      <td><?= (int)$p['noteAppreciation'] ?></td>
      <td>
        <div class="actionIcons">
          <!-- Lien vers le formulaire de modification -->
          <a href="/index.php?action=participes&op=formModifier&adherent=<?=$p['numAdherent']?>&seance=<?= (int)$p['numSeance'] ?>">
            <i class="fa-solid icons fa-pen-to-square fa-xl"></i>
          </a>

          <!-- Formulaire de suppression de la participation -->
          <div class="activite-row">
              <form class="confirm-delete" action="/index.php?action=participes&op=suppression" method="POST" aria-label="Supprimer <?= htmlspecialchars($a['nomActivite'] ?? 'l\'activité') ?>">
                <!-- Identifiants nécessaires pour la suppression -->
                <input type="hidden" name="numAdherent" value="<?= htmlspecialchars((string)$p['numAdherent']) ?>">
                <input type="hidden" name="numSeance" value="<?= htmlspecialchars((string)$p['numSeance']) ?>">
                <!-- Nom de l'activité pour affichage dans la confirmation -->
                <input type="hidden" name="nomActivite" value="<?= htmlspecialchars($p['nomActivite'] ?? '') ?>">
                <!-- Bouton de suppression -->
                <button class="btnSupprimerActivite" type="submit" title="Supprimer">
                    <i class="fa-solid icons fa-trash fa-xl" aria-hidden="true"></i>
                    <span class="sr-only">Supprimer <?= htmlspecialchars($p['nomActivite'] ?? '') ?></span>
                </button>
              </form>
          </div>
        </div>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</section>

<?php
// Récupère le contenu HTML généré et l'inclut dans le layout principal
$content = ob_get_clean();
include (__DIR__.'/../views/layouts/layout.php');
?>