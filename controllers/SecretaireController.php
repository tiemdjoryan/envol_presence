<?php

require_once '../models/SecretaireModel.php';
$secretairemodel = new SecretaireModel();

// Sécurisation de la variable action pour éviter les notices PHP
$action = isset($_GET['action']) ? $_GET['action'] : '';

switch($action) { 
    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom']);
            $prenom = trim($_POST['prenom']);
            $email = trim($_POST['email']);
            $mot_de_passe = $_POST['mot_de_passe'];

            // 1. D'abord, on valide si les champs sont vides
            if (empty($nom) || empty($prenom) || empty($email) || empty($mot_de_passe)) {
                $erreur = 'Veuillez remplir tous les champs';
                require_once '../views/ajout_secretaire.php';
                exit();
            }

            // Optionnel mais TRÈS recommandé : Hachage du mot de passe pour la sécurité
            // $mot_de_passe_hache = password_hash($mot_de_passe, PASSWORD_DEFAULT);

            // 2. Si tout est bon, on hydrate le modèle
            $secretairemodel->setNomSecretaire($nom);
            $secretairemodel->setPrenomSecretaire($prenom);
            $secretairemodel->setEmailSecretaire($email);
            $secretairemodel->setMot($mot_de_passe); // Utilisez $mot_de_passe_hache si vous activez le hachage

            // 3. On sauvegarde
            $secretaire = $secretairemodel->create();
            if($secretaire!==0){ 
            header('Location:../views/liste_secretaires.php');
            exit();
            }
        }
        require_once '../views/ajout_secretaire.php';
        break;  
     
    case 'modifier':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = trim($_POST['nom']);
            $prenom = trim($_POST['prenom']);
            $email = trim($_POST['email']);

            if (empty($nom) || empty($prenom) || empty($email)) {
                $erreur = 'Veuillez remplir tous les champs';
                // On recharge les anciennes données pour ne pas vider le formulaire
                $secretaire = $secretairemodel->findById($id);
                require_once '../views/modifier_secretaire.php';
                exit();
            }
            
            $secretairemodel->update($id, $nom, $prenom, $email);
            header('Location: ../controllers/SecretaireController.php?action=liste&msg=Secrétaire modifiée');
            exit();
        }
        
        $secretaire = $secretairemodel->findById($id);
        require_once '../views/modifier_secretaire.php';
        break;

    case 'liste':
        $secretaire = $secretairemodel->findAll();
        require_once '../views/liste_secretaires.php';
        break;

    case 'supprimer':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) {
            $secretairemodel->delete($id);
        }
        header('Location: ../controllers/SecretaireController.php?action=liste&msg=Secrétaire supprimée');
        exit();
        break;

    default:
        header('Location: ../controllers/SecretaireController.php?action=liste');
        exit();
}
?>