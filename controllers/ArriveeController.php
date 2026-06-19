<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['role'])) {
    header('Location: ../views/login.php');
    exit();
}

require_once '../Models/ArriveeModel.php';
$arriveeModel = new ArriveeModel();

$action = isset($_GET['action']) ? $_GET['action'] : '';

// ===== FORMULE DE HAVERSINE EN PHP =====
function calculerDistance($lat1, $lon1, $lat2, $lon2) {
    $R    = 6371000;
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a    = sin($dLat/2) * sin($dLat/2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLon/2) * sin($dLon/2);
    $c    = 2 * atan2(sqrt($a), sqrt(1-$a));
    return $R * $c;
}

switch ($action) {

    // ===== AFFICHER LA PAGE DE POINTAGE =====
    case 'afficher':

        if ($_SESSION['role'] !== 'stagiaire') {
            header('Location: ../views/login.php');
            exit();
        }

        $id_stagiaire  = $_SESSION['id'];
        $pointage_jour = $arriveeModel->getPointageDuJour($id_stagiaire);
        require_once '../views/pointage.php';
        break;

    // ===== ENREGISTRER LE POINTAGE =====
    case 'pointer':

        if ($_SESSION['role'] !== 'stagiaire') {
            header('Location: ../views/login.php');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ../views/pointage.php');
            exit();
        }

        // Récupérer les coordonnées GPS envoyées par JavaScript
        $latitude  = isset($_POST['latitude'])  ? (float)$_POST['latitude']  : 0;
        $longitude = isset($_POST['longitude']) ? (float)$_POST['longitude'] : 0;

        // Vérifier que les coordonnées ne sont pas vides
        if ($latitude == 0 || $longitude == 0) {
            header('Location: ../views/pointage.php?erreur=Position GPS non disponible');
            exit();
        }

        // Vérifier la distance côté serveur
        $lat_entreprise = 5.469754;
        $lng_entreprise = 10.416782;
        $perimetre_max  = 8;

        $distance = calculerDistance(
            $latitude, $longitude,
            $lat_entreprise, $lng_entreprise
        );

        if ($distance > $perimetre_max) {
            header('Location: ../views/pointage.php?erreur=Vous n\'êtes pas dans le périmètre de l\'entreprise');
            exit();
        }

        $id_stagiaire = $_SESSION['id'];

        // Vérifier si le stagiaire a déjà pointé aujourd'hui
        if ($arriveeModel->dejaPointe($id_stagiaire)) {
            header('Location: ../views/pointage.php?erreur=Vous avez déjà pointé aujourd\'hui');
            exit();
        }

        // Enregistrer le pointage
        $arriveeModel->pointer($id_stagiaire);

        header('Location: ../controllers/ArriveeController.php?action=afficher&msg=Présence enregistrée avec succès');
        exit();
        break;

    
    case 'historique_stagiaire':

    if ($_SESSION['role'] !== 'stagiaire') {
        header('Location: ../views/login.php');
        exit();
    }
     
    require_once '../views/historique_presence.php';
    break;

    case 'dashboard':
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    $id_stagiaire = $_SESSION['id'];
    
    // On récupère les 5 derniers pointages
    $historique_recent = $arriveeModel->getHistoriqueRecent($id_stagiaire);
    
    // On charge la vue du tableau de bord
    require_once '../views/mon dashboard stagiaire.php';
    break;

    default:
        header('Location: ../controllers/ArriveeController.php?action=afficher');
        exit();
}

?>