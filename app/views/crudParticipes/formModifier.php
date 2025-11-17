<?php
$title = "Modifier une participation";
ob_start();
?>
<section id="forms">
        <a href="/index.php?action=participes&op=index" class="buttons btnRetour">Retour</a>
  <form class="formStyle" action="/index.php?action=participes&op=modifier" method="POST">
    <!-- Anciennes clés (WHERE) : si tu les as en GET, tu peux aussi les passer ici -->
    <input type="hidden" name="oldNumAdherent" value="<?= htmlspecialchars((string)($_GET['adherent'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="oldNumSeance" value="<?= htmlspecialchars((string)($_GET['seance'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">

    <label for="numAdherent">Adhérent</label>
    <select name="numAdherent" id="numAdherent" required>
      <option value="">-- Choisir un adhérent --</option>
      <?php foreach ($listeAdherents as $a):
            $val = (string)$a['numAdherent'];
            $sel = ((string)$numAdherent !== '' && (string)$numAdherent === $val) ? 'selected' : '';?>
        <option value="<?= htmlspecialchars($val, ENT_QUOTES, 'UTF-8') ?>" <?= $sel ?>>
          <?= htmlspecialchars((string)$a['nom'], ENT_QUOTES, 'UTF-8') ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label for="numSeance">Séance</label>
    <select name="numSeance" id="numSeance" required>
      <option value="">-- Choisir une séance --</option>
      <?php foreach ($listeSeances as $s):
            $val = (string)$s['numSeance'];
            $sel = ((string)$numSeance !== '' && (string)$numSeance === $val) ? 'selected' : '';
            $libDate  = isset($s['dateDebut']) ? (string)$s['dateDebut'] : ('#'.$val);
            $libHeure = isset($s['heureDebut']) ? ' ' . substr((string)$s['heureDebut'], 0, 5) : '';
            $libAct   = isset($s['nomActivite']) ? ' ' . (string)$s['nomActivite'] : '';?>
        <option value="<?= htmlspecialchars($val, ENT_QUOTES, 'UTF-8') ?>" <?= $sel ?>>
          <?= htmlspecialchars($libDate . $libHeure . $libAct, ENT_QUOTES, 'UTF-8') ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label for="noteAppreciation">Note (optionnelle)</label>
    <input type="number" name="noteAppreciation" id="noteAppreciation" min="0" max="5" value="<?= htmlspecialchars((string)$noteAppreciation, ENT_QUOTES, 'UTF-8') ?>">
    <input type="submit" value="Enregistrer">
  </form>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../views/layouts/layout.php';