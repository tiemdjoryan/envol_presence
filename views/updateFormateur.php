<?php
    require_once "../controllers/packagesFormateur.php";
    $id=$_GET['id'];
    $formateur=$formateurmodel->find($id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UPDATE D'UN FORMATEUR</title>
    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../projet bootstrap/vendor/fonts/css/all.min.css">
    <script src="../../projet bootstrap/vendor/jquery-ui-1.12.1/external/jquery/jquery.js"></script>
    <script src="../../projet bootstrap/vendor/js/jquery-ui.min.js"></script>
    <script src="../../projet bootstrap/vendor/js/bootstrap.min.js"></script>

    <style>
        label{
            font-weight:bold;
            justify-content:left;
        }
        .titre{
            justify-content:center;
            color : blue;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row my-5 py-5">
            <div class="col-md-3"></div> 
            <div class="col-md-6 px-5 py-5 border rounded">
                <div class="row titre mb-2"><h5 style="font-size:30px;">MODIFIER UN FORMATEUR</h5></div>
                <form action="../controllers/FormateurController.php?action=update" enctype="multipart/form-data"  method="POST">
                    <div class="row my-2">
                        <input type="hidden" name= "id" value="<?= $_GET['id'] ?>">
                    </div>
                    <div class="row my-2">
                        <label for="">NOM DU FORMATEUR</label>
                    </div>
                    <div class="row ">
                        <input type="text" name="nom" value="<?= $formateur->nom_formateur?>" class="form-control">
                    </div>
                    <div class="row">
                        <label for="">PRENOM DU FORMATEUR</label>
                    </div>
                    <div class="row">
                        <input type="text" name="prenom" value="<?= $formateur->prenom_formateur?>" class="form-control">
                    </div>
                    <div class="row">
                        <label for="">Email</label>
                    </div>
                    <div class="row">
                        <input type="email" name="email" value="<?= $formateur->email_formateur?>" class="form-control">
                    </div>
                    <div class="row">
                        <label for="">Spécialité</label>
                    </div>
                    <div class="row">
                        <input type="text" name="specialite" value="<?= $formateur->specialite?>" class="form-control">
                    </div>
                    <div class="row">
                        <label for="">Téléphone</label>
                    </div>
                    <div class="row">
                        <input type="number" name="tel" id="" value="<?= $formateur->telephone?>" class="form-control">
                    </div>
                    <div class="row">
                        <label for="">Mot de passe</label>
                    </div>
                    <div class="row">
                        <input type="password" name="mot_de_passe" id="" value="<?= $formateur->mot_de_passe?>" class="form-control">
                    </div>

                    <div class="row justify-content-center mt-3">
                        <button class="btn btn-danger mr-3" type="reset">CANCEL</button>
                        <button class="btn btn-success" type="submit">AJOUTER</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>