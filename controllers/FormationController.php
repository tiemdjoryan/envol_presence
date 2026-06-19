<?php
   require_once 'packagesFormation.php';
   $action = $_GET['action'];

   if($action=='create'){
    $nom_formateur=$_POST['id_formateur'];
    $formationmodel->setNomFormateur($nom_formateur);

    $libelle = $_POST['libelle'];
    $formationmodel->setLibelle($libelle);

    $description = $_POST['description'];
    $formationmodel->setDescription($description);

    $date_debut = $_POST['date_debut'];
    $formationmodel->setDatedebut($date_debut);

    $date_fin = $_POST['date_fin'];
    $formationmodel->setDatefin($date_fin);

    $id_formation = $formationmodel->create();

    if($id_formation===0){
        $msg='Echec de la création';
        header('location:../views/createFormation.php?msg=' .$msg);
    }
    else {
        $msg='Création réussie';
        header('location:../views/liste_formations.php?msg=' .$msg);
    }
   }

   if($action=='update'){
    $id = $_POST['id'];
    $formationmodel->setIdFormation($id);

    $nom_formateur=$_POST['id_formateur'];
    $formationmodel->setNomFormateur($nom_formateur);

    $libelle = $_POST['libelle'];
    $formationmodel->setLibelle($libelle);

    $description = $_POST['description'];
    $formationmodel->setDescription($description);

    $date_debut = $_POST['date_debut'];
    $formationmodel->setDatedebut($date_debut);

    $date_fin = $_POST['date_fin'];
    $formationmodel->setDatefin($date_fin);

    $formation = $formationmodel->update($nom_formateur,$libelle,$description,$date_debut,$date_fin,$id);

    if($formation===0){
        $msg='Echec de la modification';
        header('location:../views/updateFormation.php?msg=' .$msg);
    }
    else {
        $msg='Modification réussie';
        header('location:../views/liste_formations.php?msg=' .$msg);
    }
   }

   if($action == 'delete'){
    $id = $_REQUEST['id'];
    $formationmodel->setIdFormation($id);

    $formation = $formationmodel->delete($id);
    if($formation && $formation===0){
        $msg = 'Suppression échouée';
        header ('location:../views/liste_formations.php?msg=' .$msg);
    }
    else{
        $msg =  'Suppression réussie';
        header('location:../views/liste_formations.php?msg=' .$msg);
    }
   }


?>