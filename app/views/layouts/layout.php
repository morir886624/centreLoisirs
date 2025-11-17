<!DOCTYPE html>
<html lang="fr">
    <head>
        <!-- Encodage des caractères -->
        <meta charset="UTF-8">
        <!-- Responsive design pour tous les appareils -->
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <!-- Icônes et polices externes -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-..." crossorigin="anonymous" referrerpolicy="no-referrer">
        <link href="https://fonts.googleapis.com/icon?family=Material+Symbols+Outlined" rel="stylesheet">

        <!-- Favicon du site -->
        <link rel="shortcut icon" href="assets/images/logo.png" type="image/x-icon">

        <!-- Feuilles de style du projet -->
        <link rel="stylesheet" href="/assets/css/main.css">
        <link rel="stylesheet" href="/assets/css/header.css">
        <link rel="stylesheet" href="/assets/css/footer.css">
        <link rel="stylesheet" href="/assets/css/forms.css">
        <link rel="stylesheet" href="/assets/css/confirmation.css">

        <!-- Titre dynamique de la page -->
        <title> <?= $title ?></title>
    </head>
    <body>
        <!-- Inclusion du header commun -->
        <?php include (__DIR__. "/../partiels/header.php"); ?> 

        <main>
            <!-- Affichage des messages de succès -->
            <?php if (!empty($succes)): ?>
            <div class="alert success"><?= htmlspecialchars($succes) ?></div>
            <?php endif; ?>

            <!-- Affichage des messages d'erreur -->
            <?php if (!empty($erreur)): ?>
            <div class="alert error"><?= htmlspecialchars($erreur) ?></div>
            <?php endif; ?>

            <!-- Affichage des messages informatifs -->
            <?php if (!empty($messages)): ?>
            <div class="alert info"><?= htmlspecialchars($messages) ?></div>
            <?php endif; ?>

            <!-- Contenu principal de la page -->
            <?= $content ?>

            <!-- Modale de confirmation de suppression -->
            <div id="confirmModal" class="modal" aria-hidden="true">
                <div id="modalOverlay" class="modal-overlay"></div>
                <div id="modalPanel" class="modal-panel">
                    <h2 id="modalTitle">Confirmer la suppression</h2>
                    <p id="modalMessage">Voulez-vous vraiment supprimer ?</p>
                    <div class="modal-actions">
                        <button id="confirmYes" class="btn btn-yes" type="button">Oui</button>
                        <button id="confirmNo" class="btn btn-no" type="button">Non</button>
                    </div>
                </div>
            </div>
        </main>

        <!-- Inclusion du footer commun -->
        <?php include (__DIR__. '/../partiels/footer.php'); ?>

        <!-- Scripts JavaScript -->
        <script src="/assets/js/script.js"></script>
        <script src="/assets/js/confirmation.js"></script>
    </body>
</html>