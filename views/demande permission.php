<?php
   if(session_status() == PHP_SESSION_NONE){
    session_start();
   }
   
   if(!isset($_SESSION['role']) || $_SESSION['role'] !== 'stagiaire'){
    header('location:../views/login.php');
    exit();
   }
   require_once '../controllers/packages.php';
   $stagiaire = $stagiairemodel->findNom();
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>DEMANDE PERMISSION</title>
        <link rel="stylesheet" href="../../projet bootstrap/vendor/css/bootstrap.min.css">
        <link rel="stylesheet" href="../../projet bootstrap/vendor/fonts/css/all.min.css">
        <script src="../../projet bootstrap/vendor/jquery-ui-1.12.1/external/jquery/jquery.js"></script>
        <script src="../../projet bootstrap/vendor/js/jquery-ui.min.js"></script>
        <script src="../../projet bootstrap/vendor/js/bootstrap.min.js"></script>
    </head>
    <body style="background-color: rgba(255, 255, 255, 0.8);">
        <div class="container-fluid">
            <div class="row">
                <?php include_once 'sidebar_stagiaire.php'; ?>
                <div class="col-md-9   bg-light " >
                    <?php include_once 'header_stagiaire.php' ?>
                    


                <div class="row pt-4">
                    <div class="col-md-2"></div>
                    <div class="col-md-8 border p-5 shadow">

                   
                    <div class="row justify-content-center font-weight-bold" style="font-size: 25px; color: rgb(26, 21, 21);">DEMANDE DE PERMISSION</div>
                    <div class="row my-3 ">
                        <?php if(isset($erreur)): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($erreur) ?>
                            </div>
                        <?php endif; ?>                      
                    </div>
                    <hr class="bg-light">
                    <form action="../controllers/DemandeController.php?action=creer" method="POST">
                        <div class="row my-3">
                            <input type="text" class="form-control border-0" value="<?= $_SESSION['nom'] .' '. $_SESSION['prenom'] ?>" readonly>
                        </div>
                        <hr class="bg-light">
                        <div class="row my-3">
                            <input type="date" class="form-control border-0" name="date_permission" placeholder="DATE" required>
                        </div>
                        <hr class="bg-light">
                        <div class="row my-3">
                            <input type="text" class="form-control border-0" name="motif" placeholder="MOTIF" required>
                        </div>
                        <HR class="bg-light"></HR>
                        <div class="row my-3">
                            <input type="text" class="form-control border-0" name="estimation" placeholder="ESTIMATION DE LA DUREE" required>
                        </div>
                        <hr class="bg-light">
                        <div class="row my-3 justify-content-center">
                            <textarea  rows="4" cols="60" class="form-control" name="description" placeholder="JUSTIFICATION"></textarea>
                        </div>
                        
                        <div class="row my-2 justify-content-center">
                            <button type="submit" class="btn btn-success">ENVOYER</button>
                        </div>
                    </form>
                    
                 </div>
                </div>
                </div>
            </div>
        </div>
    </body>
</html>