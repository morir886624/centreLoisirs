<?php $title = "Modifier un adhérent"; ob_start(); ?>
<section id="forms">
        <a href="/index.php?action=adherents&op=index" class="buttons btnRetour">Retour</a>
    <h1>Modifier Adhérent</h1>
    
    <form class="formStyle" method="POST" action="/index.php?action=adherents&op=modifier">
  <label for="nom">Id</label>
  <input type="number" name="id" id="id" value="<?= htmlspecialchars($adherent['numAdherent'] ?? '') ?>" required>
  <label for="nom">Nom</label>
  <input type="text" name="nom" id="nom" value="<?= htmlspecialchars($adherent['nom'] ?? '') ?>" required>

  <label for="adresse">Adresse</label>
  <input type="text" name="adresse" id="adresse" value="<?= htmlspecialchars($adherent['adresse'] ?? '') ?>" required>

  <label for="codePostal">Code Postal</label>
  <input type="number" name="codePostal" id="codePostal" value="<?= htmlspecialchars($adherent['codePostal'] ?? '') ?>" required>

  <label for="ville">Ville</label>
  <input type="text" name="ville" id="ville" value="<?= htmlspecialchars($adherent['ville'] ?? '') ?>" required>

  <label for="dateNaissance">Date de naissance</label>
  <input type="date" name="dateNaissance" id="dateNaissance" value="<?= htmlspecialchars( $adherent['dateNaissance'] ?? '') ?>" required>

  <input type="submit" value="Enregistrer">
</form>
<?php if (!empty($messages)): ?>
  <div class="<?= $messages['type'] ?>">
    <?= htmlspecialchars($messages['text']) ?>
  </div>
<?php endif; ?>
</section>
<?php
$content = ob_get_clean();
include (__DIR__.'/../../views/layouts/layout.php');