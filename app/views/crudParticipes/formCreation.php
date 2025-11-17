<?php
$title = "Ajouter une participation";
ob_start();
?>
<section id="forms">
      <a href="/index.php?action=participes&op=index" class="buttons btnRetour">Retour</a>
    <form class="formStyle" action="/index.php?action=participes&op=creation" method="POST">
        <label for="numAdherent">Adhérent</label>
        <select name="numAdherent" id="numAdherent" required>
            <option value="">-- Choisir un adhérent --</option>
            <?php foreach ($listeAdherents as $a): ?>
                <option value="<?= (int)$a['numAdherent'] ?>" <?= ($numAdherent == $a['numAdherent']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($a['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="numSeance">Séance</label>
        <select name="numSeance" id="numSeance" required>
            <option value="">-- Choisir une séance --</option>
            <?php foreach ($listeSeances as $s): ?>
                <option value="<?= (int)$s['numSeance'] ?>" <?= ($numSeance == $s['numSeance']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($s['dateDebut']) ?> <?= htmlspecialchars($s['nomActivite']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="noteAppreciation">Note (optionnelle)</label>
        <input type="number" name="noteAppreciation" id="noteAppreciation" min="0" max="5"
               value="<?= htmlspecialchars((string)$noteAppreciation) ?>">

        <input type="submit" value="Enregistrer">
    </form>
</section>
<?php
$content = ob_get_clean();
include __DIR__ . '/../../views/layouts/layout.php';