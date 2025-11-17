<?php
$title = "Modification de séance";
ob_start();
?>
<section id="forms">
        <a href="/index.php?action=seances&op=index" class="buttons btnRetour">Retour</a>
  <h1>Modifier une séance</h1>

  <?php if (!empty($erreur)): ?>
    <div class="error"><?= $erreur ?></div>
  <?php endif; ?>
  <?php if (!empty($messages)): ?>
    <div class="error"><?= $messages ?></div>
  <?php endif; ?>

  <?php if (empty($listeActivites)): ?>
    <p>Aucune activité disponible. Crée d’abord une activité.</p>
  <?php else: ?>
    <form class="formStyle" action="/index.php?action=seances&op=modifier" method="POST">
        <label for="id">Id</label>
        <input type="number" name="id" id="id" value="<?= htmlspecialchars($seance['numSeance'] ?? '') ?>" required>
      <label for="dateDebut">Date de début</label>
      <input type="date" name="dateDebut" id="dateDebut" required
             value="<?= htmlspecialchars($seance['dateDebut'] ?? '') ?>">

      <label for="heureDebut">Heure de début</label>
      <input type="time" name="heureDebut" id="heureDebut" required
             value="<?= htmlspecialchars($seance['heureDebut'] ?? '') ?>">

      <label for="numActivite">Activité</label>
      <select name="numActivite" id="numActivite" required>
        <option value="">-- Choisir une activité --</option>
        <?php foreach ($listeActivites as $a): 
              $val = (int)$a['numActivite'];
              $txt = $a['nomActivite'];
              $selected = ((int)($seance['numActivite'] ?? 0) === $val) ? 'selected' : '';
        ?>
          <option value="<?= $val ?>" <?= $selected ?>>
            <?= htmlspecialchars($txt, ENT_QUOTES, 'UTF-8') ?>
          </option>
        <?php endforeach; ?>
      </select>

      <input type="submit" value="Enregistrer">
    </form>
  <?php endif; ?>
</section>
<?php
$content = ob_get_clean();
include (__DIR__.'/../../views/layouts/layout.php');