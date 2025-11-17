<?php
$title = "Création de séance";
ob_start();
?>
<section id="forms">
        <a href="/index.php?action=seances&op=index" class="buttons btnRetour">Retour</a>
  <h1>Ajouter une séance</h1>

  <?php if (!empty($erreur)): ?>
    <div class="error"><?= $erreur ?></div>
  <?php endif; ?>
  <?php if (!empty($messages)): ?>
    <div class="error"><?= $messages ?></div>
  <?php endif; ?>

  <?php if (empty($listeActivites)): ?>
    <p style="color:#b00;">Aucune activité disponible. Crée d’abord une activité.</p>
  <?php else: ?>
    <form class="formStyle" action="/index.php?action=seances&op=creation" method="POST">
      <label for="dateDebut">Date de début</label>
      <input type="date" name="dateDebut" id="dateDebut" required
             value="<?= htmlspecialchars($old['dateDebut'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

      <label for="heureDebut">Heure de début</label>
      <input type="time" name="heureDebut" id="heureDebut" required
             value="<?= htmlspecialchars($old['heureDebut'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

      <label for="numActivite">Activité</label>
      <select name="numActivite" id="numActivite" required>
        <option value="">-- Choisir une activité --</option>
        <?php foreach ($listeActivites as $a): 
              $val = (int)$a['numActivite'];
              $txt = $a['nomActivite'];
              $selected = ((int)($old['numActivite'] ?? 0) === $val) ? 'selected' : '';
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