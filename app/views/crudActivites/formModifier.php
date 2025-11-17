
<?php $title = "Modifier des activités"; ob_start(); ?>
<section id="forms">
        <a href="/index.php?action=activites&op=index" class="buttons btnRetour">Retour</a>
    <h1>Ajouter des Activités</h1>

    <?php if (!empty($messages)): ?>
      <p><?= htmlspecialchars($messages) ?></p>
    <?php endif; ?>

    <form class="formStyle" action="/index.php?action=activites&op=modifier" method="POST">
        <label for="id">Id Activité</label>
        <input type="number" name="id" id="id" value="<?= htmlspecialchars($_GET['id'] ?? '') ?>" required>

        <label for="nomActivite">Nom Activité</label>
        <input type="text" name="nomActivite" id="nomActivite" value="<?= htmlspecialchars($_GET['nomActivite'] ?? '') ?>" required>

        <label for="prixUnitaire">Prix unitaire</label>
        <input type="number" step="0.01" name="prixUnitaire" id="prixUnitaire" value="<?= htmlspecialchars($_GET['prixUnitaire'] ?? '') ?>" required>

        <label for="coutUnitaire">Cout unitaire</label>
        <input type="number" step="0.01" name="coutUnitaire" id="coutUnitaire" value="<?= htmlspecialchars($_GET['coutUnitaire'] ?? '') ?>" required>

        <input type="submit" value="Enregistrer">
    </form>
</section>
<?php
$content = ob_get_clean();
include (__DIR__.'/../../views/layouts/layout.php');