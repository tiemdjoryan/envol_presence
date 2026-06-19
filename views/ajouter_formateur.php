<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AJOUT D'UN FORMATEUR</title>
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
        <div class="row ">
            <?php include 'sidebar_admin.php' ?>
            <div class="col-md-9 ">
                <?php include 'stagiaire/header_stagiaire.php' ?>

                <div class="px-5 py-5 m-4 border rounded shadow">
                <form action="../controllers/FormateurController.php?action=create" class=" "  method="POST">
                    <div class="row titre mb-2"><h5 style="font-size:30px;">AJOUTER UN FORMATEUR</h5></div>
                    <div class="row my-2">
                        <label for="">NOM DU FORMATEUR</label>
                    </div>
                    <div class="row ">
                        <input type="text" name="nom" id="" class="form-control">
                    </div>
                    <div class="row">
                        <label for="">PRENOM DU FORMATEUR</label>
                    </div>
                    <div class="row">
                        <input type="text" name="prenom" id="" class="form-control">
                    </div>
                    <div class="row">
                        <label for="">Email</label>
                    </div>
                    <div class="row">
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="row">
                        <label for="">Spécialité</label>
                    </div>
                    <div class="row">
                        <input type="text" name="specialite" class="form-control">
                    </div>
                    <div class="row">
                        <label for="">Téléphone</label>
                    </div>
                    <div class="row">
                        <input type="number" name="tel" id="" class="form-control">
                    </div>
                    <div class="row">
                        <label for="">Mot de passe</label>
                    </div>
                    <div class="row">
                        <input type="password" name="mot_de_passe" id="" class="form-control">
                    </div>

                    <div class="row justify-content-center mt-3">
                        <button class="btn btn-danger mr-3" type="reset">CANCEL</button>
                        <button class="btn btn-success" type="submit">AJOUTER</button>
                    </div>
                </form>
            </div></div>
        </div>
    </div>
</body>
</html>