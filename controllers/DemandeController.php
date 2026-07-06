<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérification globale de la session pour éviter le code dupliqué
if (!isset($_SESSION['role'])) {
    header('Location: ../views/login.php');
    exit();
}

require_once '../models/DemandeModel.php'; // Attention à la casse du dossier (models ou Models)
$demandemodel = new DemandeModel();

$action = isset($_GET['action']) ? $_GET['action'] : '';

switch ($action) {
    case 'creer': 
        if ($_SESSION['role'] !== 'stagiaire') {
            header('Location: ../views/login.php');
            exit();
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $motif = trim($_POST['motif']);
            $date_permission = $_POST['date_permission'];
            $estimation = trim($_POST['estimation']);
            $description = trim($_POST['description']);
            $id_stagiaire = $_SESSION['id'];

            if (empty($motif) || empty($date_permission) || empty($estimation) || empty($description)) {
                $erreur = 'Veuillez remplir tous les champs';
                require_once '../views/demande permission.php'; // Attention aux espaces dans vos noms de fichiers !
                exit();
            }

            $demandemodel->creerDemande($motif, $date_permission, $estimation, $description, $id_stagiaire);
           
            $msg = 'Demande envoyée avec succès';
            // CORRECTION : Suppression de l'espace dans &msg=
           header('Location: ../controllers/DemandeController.php?action=mes_demandes&msg=' . urlencode($msg));
            exit();
        }
        require_once '../views/demande permission.php';
        break;

    case 'mes_demandes':
        if ($_SESSION['role'] !== 'stagiaire') {
            header('Location: ../views/login.php');
            exit();
        }
        $id_stagiaire = $_SESSION['id'];
        $demandes = $demandemodel->getMesDemandes($id_stagiaire);
        require_once '../views/mes demandes.php';
        break;

    case 'accepter':
        if ($_SESSION['role'] !== 'secretaire') {
            header('Location: ../views/login.php');
            exit();
        }
        

        $id_demande = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($id_demande > 0) {
            // 1. Accepter la demande en BDD
            $demandemodel->repondre($id_demande, 'acceptee');
            $demandemodel->disparaitre();

            // 2. Récupérer les informations de cette demande
            $demande = $demandemodel->getDemandeById($id_demande);

            // Sécurité : On vérifie qu'on a bien trouvé la demande avant d'insérer l'absence
            if ($demande) {
                require_once '../models/ArriveeModel.php';
                $arriveeModel = new ArriveeModel();
                
                // Si votre fetch renvoie un objet (PDO::FETCH_OBJ)
                $id_stagiaire_absent = $demande->id_stagiaire;
                $date_absent = $demande->date_permission;

                // Si votre fetch renvoie un tableau, commentez au-dessus et décommentez ici :
                // $id_stagiaire_absent = $demande['id_stagiaire'];
                // $date_absent = $demande['date_permission'];

                $arriveeModel->insererAbsencePermission($id_stagiaire_absent, $date_absent);
            }
        }

        header('Location: ../controllers/DemandeController.php?action=liste_secretaire&msg=Demande acceptée');
        exit();
        break;

    case 'refuser':
        if ($_SESSION['role'] !== 'secretaire') {
            header('Location: ../views/login.php');
            exit();
        }

        $id_demande = isset($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($id_demande > 0) {
            $demandemodel->repondre($id_demande, 'refusee');
        }

        header('Location: ../controllers/DemandeController.php?action=liste_secretaire&msg=Demande refusée');
        exit();
        break;

    case 'liste_secretaire':
        if ($_SESSION['role'] !== 'secretaire') {
            header('Location: ../views/login.php');
            exit();
        }

        $demandes = $demandemodel->getDemandesEnAttente();
        
        require_once '../views/liste_demandes.php';
        break;
    
    case 'lire':
        if ($_SESSION['role'] !== 'secretaire') {
            header('Location: ../views/login.php');
            exit();
        }

        $id_demande = isset($_GET['id']) ? (int)$_GET['id'] : 0;
       $demande = $demandemodel->getDemandeById($id_demande);
        require_once '../views/detail_demande.php';
        break;
        
    default:
        // Redirection par défaut si l'action n'est pas reconnue
        header('Location: ../views/login.php');
        exit();
}
?>