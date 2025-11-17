<?php $title = "Création d'activité"; ob_start(); ?>
<section id="forms">
      <a href="/index.php?action=activites&op=index" class="buttons btnRetour">Retour</a>
    <h1>Ajouter des Activités</h1>

    <?php if (!empty($messages)): ?>
      <p><?= htmlspecialchars($messages) ?></p>
    <?php endif; ?>
    <form class="formStyle" action="/index.php?action=activites&op=creation" method="POST">
        <label for="nom">Nom Activité</label>
        <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($old['nomActivite'] ?? '') ?>" required>

        <label for="prixUnitaire">Prix unitaire</label>
        <input type="number" step="0.01" name="prixUnitaire" id="prixUnitaire" value="<?= htmlspecialchars($old['prixUnitaire'] ?? '') ?>" required>

        <label for="coutUnitaire">Cout unitaire</label>
        <input type="number" step="0.01" name="coutUnitaire" id="coutUnitaire" value="<?= htmlspecialchars($old['coutUnitaire'] ?? '') ?>" required>

        <input type="submit" value="Enregistrer">
    </form>

</section>
<?php
$content = ob_get_clean();
include (__DIR__.'/../../views/layouts/layout.php');