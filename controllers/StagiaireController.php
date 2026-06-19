<?php
  require_once 'packages.php';
  $action=$_GET['action'];

  if (session_status() == PHP_SESSION_NONE) {
    session_start();
  }

  if($action=='create'){
    $libelle=$_POST['libelle'];
    $stagiairemodel->setLibelle($libelle);

    $nom=$_POST['nom'];
    $stagiairemodel->setNomStagiaire($nom);
    
    $prenom=$_POST['prenom'];
    $stagiairemodel->setPrenomStagiaire($prenom);
    
    $email=$_POST['email'];
    $stagiairemodel->setEmailStagiaire($email);

    $date=$_POST['date'];
    $stagiairemodel->setDateStagiaire($date);

    $mot_de_passe=$_POST['mot_de_passe'];
    $stagiairemodel->setMotStagiaire($mot_de_passe);


    $id_stagiaire = $stagiairemodel->create();

    if($id_stagiaire===0){
        $msg='Echec de creation';
        header('location:../views/Ajouter stagiaire.php?msg=' .$msg);
    }
    else {
        $msg='Creation reussie';
        header('location:../views/liste stagiaires.php?msg=' .$msg);
    }
  }

  elseif($action =='delete'){
    $id_stagiaire = $_REQUEST['id'];
    $stagiairemodel->setIdStagiaire($id_stagiaire);

    $stagiaire = $stagiairemodel->delete($id_stagiaire);
    if($stagiaire && $stagiaire===0){
      $msg = 'Suppression echouée';
      header('location:../views/liste stagiaires.php?msg = ' .$msg);
    }
    else{
      $msg = 'Suppression réussie';
      header('location:../views/liste stagiaires.php?msg =' .$msg);
    }
  }

  elseif($action == 'update'){
    $libelle=$_POST['libelle'];
    $stagiairemodel->setLibelle($libelle);

    $nom=$_POST['nom'];
    $stagiairemodel->setNomStagiaire($nom);
    
    $prenom=$_POST['prenom'];
    $stagiairemodel->setPrenomStagiaire($prenom);
    
    $email=$_POST['email'];
    $stagiairemodel->setEmailStagiaire($email);

    $date=$_POST['date'];
    $stagiairemodel->setDateStagiaire($date);
    
    

    $mot_de_passe=$_POST['mot_de_passe'];
    $stagiairemodel->setMotStagiaire($mot_de_passe);

    $id=$_POST['id'];
    $stagiairemodel->setIdStagiaire($id);

    $stagiaire = $stagiairemodel->update($libelle,$nom,$prenom,$email,$date,$id);

    if($stagiaire===0){
      $msg = 'Modification échouée';
      header('location:../views/updateStagiaire.php?msg = ' .$msg);
    }
    else{
      $msg = 'Modification réussie';
      header('location:../views/liste stagiaires.php?msg= ' .$msg);
    }
  }


  // Dans votre Contrôleur...
switch($action) {

    case 'mon_profil':

      if (session_status() == PHP_SESSION_NONE) {
          session_start();
       }
       $id_stagiaire = $_SESSION['id'];
       $profil = $stagiairemodel->find($id_stagiaire);
       
        // 1. Vérifier que l'utilisateur est connecté
        if(!isset($_SESSION['id'])) {
            header('Location: ../views/login.php');
            exit();
        }
        
        // 2. Charger les infos depuis le modèle
        
        
        
        // 3. Inclure la vue profil
        require_once '../views/profil.php';
        break;


    case 'changer_mdp':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_stagiaire = $_SESSION['id'];
            $ancien_mdp = $_POST['ancien_mdp'];
            $nouveau_mdp = $_POST['nouveau_mdp'];
            $confir_mdp = $_POST['confir_mdp'];
            
            // Récupérer le profil pour vérifier l'ancien mot de passe
            $profil = $stagiairemodel->find($id_stagiaire);
            
            // Vérifications de sécurité
            if (!password_verify($ancien_mdp, $profil->mot_de_passe)) {
                $erreur = "L'ancien mot de passe est incorrect.";
            } elseif ($nouveau_mdp !== $confir_mdp) {
                $erreur = "Les deux nouveaux mots de passe ne correspondent pas.";
            } elseif (strlen($nouveau_mdp) < 6) {
                $erreur = "Le nouveau mot de passe doit faire au moins 6 caractères.";
            } else {
                // Tout est bon, on modifie
                $stagiairemodel->modifierMotDePasse($id_stagiaire, $nouveau_mdp);
                $succes = "Votre mot de passe a été modifié avec succès !";
            }
            
            // On recharge la vue avec le message (succès ou erreur)
            require_once '../views/profil.php';
        }
        break;

      case 'afficher':
       header('location:../views/liste stagiaires.php');
       break;
      
       case 'ajouter':
        header('location:../views/Ajouter stagiaire.php');
        break;
}

?>