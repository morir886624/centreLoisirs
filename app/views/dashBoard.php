<?php 
$title = "Dash board"; // Titre de la page
ob_start(); // Démarre la temporisation de sortie pour capturer le contenu HTML
?>

<!-- Section d’introduction du tableau de bord -->
<section class="secPremiere">
    <div class="titrePre">
        <h1>Tableau de Bord</h1>
        <p>Vue d'ensemble des activités et participations</p>
    </div>

    <!-- Conteneur des indicateurs statistiques -->
    <div class="containerSecPre">

        <!-- Bloc : nombre total d’adhérents -->
        <div class="divsSecPre">
            <div class="divDonnee">
                <p>Total Adherents</p>
                <span><?= htmlspecialchars($nbrAdherent) ?></span> 
            </div>
            <i class="fa-solid fa-people-group"></i>
        </div>

        <!-- Bloc : nombre d’activités actives -->
        <div class="divsSecPre">
            <div class="divDonnee">
                <p>Activités Actives</p>
                <span><?= htmlspecialchars($totalActivite) ?></span> 
            </div>
            <i class="fa-solid fa-puzzle-piece"></i>
        </div>

        <!-- Bloc : nombre de séances prévues ce mois -->
        <div class="divsSecPre">
            <div class="divDonnee">
                <p>Séances ce mois</p>
                <span><?= htmlspecialchars($totalSeance) ?></span> 
            </div>
            <i class="fa-solid fa-calendar-days"></i>
        </div>

        <!-- Bloc : revenus mensuels générés -->
        <div class="divsSecPre">
            <div class="divDonnee">
                <p>Revenus mensuels</p>
                <span><?= htmlspecialchars(number_format($revenus, 2, ',', ' ')) ?> €</span>
            </div>
            <i class="fa-solid fa-money-bill-trend-up"></i>
        </div>
    </div>
</section>

<!-- Section d’analyse et de tendances -->
<section class="secAnalyse">
    <h2>Analyses et Tendances</h2>

    <div class="evoPop">
        <!-- Bloc : prochaines séances à venir -->
        <div class="evo">
            <h3>Les 3 prochaines séances</h3>
            <?php if (empty($seances)): ?>
                <p>Aucune séance à venir.</p>
            <?php else: ?>
                <ul>
                    <?php foreach ($seances as $s): ?>
                        <li>
                            <strong><?= htmlspecialchars($s['nomActivite']) ?></strong>
                            <p><?= htmlspecialchars($s['dateDebut']) ?></p>  
                            <p><?= htmlspecialchars($s['heureDebut']) ?></p> 
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <!-- Bloc : popularité des activités (à compléter) -->
        <div class="pop">
            <h3>Popularité des Activités</h3>
        </div>
    </div>

    <!-- Bloc : répartition des adhérents par tranche d’âge (à compléter) -->
    <div class="parAge">
        <h3>Répartition par Âge</h3>
    </div>
</section>

<?php
// Récupère le contenu HTML généré et l’inclut dans le layout principal
$content = ob_get_clean();
include (__DIR__.'/../views/layouts/layout.php');
?>