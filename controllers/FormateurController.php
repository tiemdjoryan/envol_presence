<?php
  require_once 'packagesFormateur.php';

  $action=$_GET['action'];
  if($action=='create'){
    $nom=$_POST['nom'];
    $formateurmodel->setNomFormateur($nom);
    
    $prenom=$_POST['prenom'];
    $formateurmodel->setPrenomFormateur($prenom);

    $email=$_POST['email'];
    $formateurmodel->setEmailFormateur($email);

    $specialite=$_POST['specialite'];
    $formateurmodel->setSpecialite($specialite);

    $telephone=$_POST['tel'];
    $formateurmodel->setTelephone($telephone);

    $mot_de_passe=$_POST['mot_de_passe'];
    $formateurmodel->setMot($mot_de_passe);

    $formateur = $formateurmodel->create();
    if($formateur===0){
        $msg = 'Creation non aboutie';
        header('location:../views/ajouter_formateur.php?msg=' .$msg);
    }
    else{
        $msg = 'Creation reussie';
        header('location:../views/liste_formateurs.php?msg=' .$msg);
    }
  }

  elseif($action=='update'){
    $id_formateur=$_POST['id'];
    $formateurmodel->setIdFormateur($id_formateur);

    $nom=$_POST['nom'];
    $formateurmodel->setNomFormateur($nom);
    
    $prenom=$_POST['prenom'];
    $formateurmodel->setPrenomFormateur($prenom);

    $email=$_POST['email'];
    $formateurmodel->setEmailFormateur($email);

    $specialite=$_POST['specialite'];
    $formateurmodel->setSpecialite($specialite);

    $telephone=$_POST['tel'];
    $formateurmodel->setTelephone($telephone);

    $mot_de_passe=$_POST['mot_de_passe'];
    $formateurmodel->setMot($mot_de_passe);

    $formateur=$formateurmodel->update($nom,$prenom,$email,$specialite,$telephone,$id_formateur);
    if($formateur===0){
        $msg = 'Echec de modification';
        header('location:../views/updateFormateur.php?msg=' .$msg);
    }
    else{
        $msg = 'Modification réussie';
        header('location:../views/liste_formateurs.php?msg=' .$msg);
    }
  }

  elseif($action=='delete'){
    $id_formateur=$_REQUEST['id'];
    $formateurmodel->setIdFormateur($id_formateur);

    $formateur=$formateurmodel->delete($id_formateur);
    if($formateur && $formateur!==0){
        $msg= 'Echec de suppression';
        header('location:../views/liste_formateurs.php?msg=' .$msg);
    }
    else{
        $msg = 'Suppression reussie';
        header ('location:../views/liste_formateurs.php?msg=' .$msg);
    }
  }

  
?>