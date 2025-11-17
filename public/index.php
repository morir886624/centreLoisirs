<?php
if (isset($_GET["action"])) {
    $action = $_GET["action"];
}else{
    $action = "dashBoard";
}



switch ($action) {
    case "dashBoard":
        require __DIR__ . '/../app/controllers/controleur_dashboard.php';
        break;

            // ***************routour Activites*****************
    case "activites":
            $op = $_GET['op'] ?? 'index';
                switch ($op) {
                    case 'index':
                        require __DIR__ . '/../app/controllers/controleur_activites.php';
                        break;
                    case 'recherche':
                        require __DIR__ . '/../app/controllers/controleur_recherche_act.php';
                    break;
                    case 'form':
                        require __DIR__ . '/../app/controllers/appelleForm.php';
                    break;
                    case 'creation':
                        require __DIR__ . '/../app/controllers/controleur_creation_act.php';
                    break;
                    case 'formModifier':
                        require __DIR__ . '/../app/controllers/appelleModifier.php';
                    break;
                    case 'modifier':
                        require __DIR__ . '/../app/controllers/controleur_modifier_act.php';
                    break;
                    case 'suppression':
                        require __DIR__ . '/../app/controllers/controleur_supp_act.php';
                    break;
                    default:
                    echo "404 - Page non trouvée";
                    break;
            };
    break;

        // ***************routour Adherents*****************
    case "adherents":
                    $op = $_GET['op'] ?? 'index';
                    
                switch ($op) {
                    case 'index':
                        require __DIR__ . '/../app/controllers/controleur_adherents.php';
                        break;
                    case 'recherche':
                        require __DIR__ . '/../app/controllers/controleur_recherche_adh.php';
                    break;
                    case 'form':
                        require __DIR__ . '/../app/controllers/appelleFormAdh.php';
                    break;
                    case 'creation':
                        require __DIR__ . '/../app/controllers/controleur_creation_adh.php';
                    break;
                    case 'formModifier':
                        require __DIR__ . '/../app/controllers/appelleModifierAdh.php';
                    break;
                    case 'modifier':
                        require __DIR__ . '/../app/controllers/controleur_modifier_adh.php';
                    break;
                    case 'suppression':
                        require __DIR__ . '/../app/controllers/controleur_supp_adh.php';
                    break;
                    default:
                    echo "404 - Page non trouvée";
                    break;
            };
        
        break;

        // ***************routour Séances*****************
    case "seances":
        $op = $_GET['op'] ?? 'index';
            switch ($op) {
                case 'index':
                    require __DIR__ . '/../app/controllers/controleur_seances.php';
                    break;
                case 'recherche':
                    require __DIR__ . '/../app/controllers/controleur_recherche_sea.php';
                break;
                case 'form':
                    require __DIR__ . '/../app/controllers/appelleFormSea.php';
                break;
                case 'creation':
                    require __DIR__ . '/../app/controllers/controleur_creation_sea.php';
                break;
                case 'formModifier':
                    require __DIR__ . '/../app/controllers/appelleModifierSea.php';
                break;
                case 'modifier':
                    require __DIR__ . '/../app/controllers/controleur_modifier_sea.php';
                break;
                case 'suppression':
                    require __DIR__ . '/../app/controllers/controleur_supp_sea.php';
                break;
                default:
                echo "404 - Page non trouvée";
                break;
             };
    break;

        // ***************routour Séances*****************
        case "participes":
            $op = $_GET['op'] ?? 'index';
            switch ($op) {
                case 'index':
                    require __DIR__ . '/../app/controllers/controleur_participations.php';
                    break;
                case 'recherche':
                    // require __DIR__ . '/../app/controllers/controleur_recherche_act.php';
                break;
                case 'form':
                    require __DIR__ . '/../app/controllers/appelleFormPar.php';
                break;
                case 'creation':
                    require __DIR__ . '/../app/controllers/controleur_creation_par.php';
                break;
                case 'formModifier':
                    require __DIR__ . '/../app/controllers/appelleModifierPar.php';
                break;
                case 'modifier':
                    require __DIR__ . '/../app/controllers/controleur_modifier_par.php';
                break;
                case 'suppression':
                    require __DIR__ . '/../app/controllers/controleur_supp_par.php';
                break;
                default:
                echo "404 - Page non trouvée";
                break;
             };
        break;

            // ***************routour Défault*****************
    default:
        echo "404 - Page non trouvée";
}