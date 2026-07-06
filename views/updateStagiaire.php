<?php
    require_once '../controllers/packages.php';
    $id= $_GET['id'];
    $stagiaire = $stagiairemodel->find($id);
    require_once '../Models/FormationModel.php';
    $formationmodel = new FormationModel();
    $formation = $formationmodel->findNom(); 
    if(session_status() == PHP_SESSION_NONE){
    session_start();
   }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MODIFICATION</title>
    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../projet bootstrap/vendor/fonts/css/all.min.css">
    <script src="../../projet bootstrap/vendor/jquery-ui-1.12.1/external/jquery/jquery.js"></script>
    <script src="../../projet bootstrap/vendor/js/jquery-ui.min.js"></script>
    <script src="../../projet bootstrap/vendor/js/bootstrap.min.js"></script>
    
    <style>
        label {
            font-weight: bold;
        }
    </style>
</head>
<body >
    <div class="container-fluid " >
        
        <div class="row">
            <?php include_once 'sidebar_secretaire.php'; ?>
            <div class="col-md-9" >
                    <?php include_once 'header_stagiaire.php' ?>
                    <div class="p-4 rounded border shadow mt-4 mx-3">
                        <div class="row justify-content-center m-3 text-primary font-weight-bold" style="font-size: 30px;">MODIFICATION D'UN STAGIAIRE</div>
                        <form action="../controllers/StagiaireController.php?action=update" enctype="multipart/form-data" method="POST" class="mt-2">
                            <div class="row">
                                <input type="hidden" name="id" id="" value="<?= $_GET['id'] ?>">
                            </div>
                            <div class="row my-2">
                                <div class="col-md-4 font-weight-bold">FORMATION</div>
                                <div class="col-md-8">
                                    <select name="libelle" id="" class="form-control">
                                        <option value="">Choisissez la formation</option>
                                        <?php
                                            foreach ($formation as $Formation){
                                        ?>
                                        <option value="<?= $Formation->libelle?>">
                                            <?= $Formation->libelle?>
                                        </option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="row my-2">
                                <div class="col-md-4">
                                    <label for="" id="nom">NOMS</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" name="nom" id="nom" value="<?= $stagiaire->nom?>" class="form-control">
                                </div>
                            </div>
                            <div class="row my-2">
                                <div class="col-md-4">
                                    <label for="" id="prenom">PRENOMS</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" name="prenom" id="prenom" value="<?= $stagiaire->prenom?>" class="form-control">
                                </div>
                            </div>
                            <div class="row my-2">
                                <div class="col-md-4">
                                    <label for="" id="email">Email</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="email" name="email" id="email" value="<?= $stagiaire->email?>" class="form-control">
                                </div>
                            </div>
                            <div class="row my-2">
                                <div class="col-md-4">
                                    <label for="" id="date">DATE NAISSANCE</label>
                                </div>
                                <div class="col-md-8">
                                    <input type="date" name="date" id="date" value="<?= $stagiaire->date_naissance?>" class="form-control">
                                </div>
                            </div>                                  
                        
                            <div class="row my-3">
                                <div class="col-md-4"></div>
                                <div class="col-md-6">
                                    <button class="btn btn-danger mx-3" type="reset">Cancel</button>
                                    <button class="btn btn-success" type="submit">Submit</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
           </div>
       </div>
</body>
</html>