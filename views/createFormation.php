<?php
   require_once '../Models/FormateurModel.php';
   $formateurmodel = new FormateurModel();
   $formateurs = $formateurmodel->findAll(); 
   if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CREER UNE FORMATION</title>
    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../projet bootstrap/vendor/fonts/css/all.min.css">
    <script src="../../projet bootstrap/vendor/jquery-ui-1.12.1/external/jquery/jquery.js"></script>
    <script src="../../projet bootstrap/vendor/js/jquery-ui.min.js"></script>
    <script src="../../projet bootstrap/vendor/js/bootstrap.min.js"></script>

    <style>
        label{
            font-weight:bold;
            justify-content:left;
            margin-top : 6px
            
        }
        .titre{
            justify-content:center;
            
        }
        .colonne{
            border : 3px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include 'sidebar_admin.php' ?>
            <div class="col-md-9 ">
                <?php include 'header_stagiaire.php' ?>
                <div class="px-5 py-5 border rounded colonne m-5 shadow">
                <div class="row titre mb-2 text-primary font-weight-bold" style="font-size:30px;">CREER UNE FORMATION</div>
                <form action="../controllers/FormationController.php?action=create"  method="POST">
                    <div class="row my-2">
                        <label for="">NOM DU FORMATEUR</label>
                    </div>
                    <div class="row ">
                        <select name="id_formateur" class="form-control" id="">
                            <?php foreach ($formateurs as $Formateur){ ?>
                              <option value="<?= $Formateur->nom_formateur ?>">
                                <?= $Formateur->nom_formateur ?>
                              </option>
                            <?php  } ?>
                            <option value="">Choisissez un formateur</option>
                        </select>
                    </div>
                    <div class="row">
                        <label for="">LIBELLE</label>
                    </div>
                    <div class="row">
                        <input type="text" name="libelle" id="" class="form-control">
                    </div>
                    <div class="row">
                        <label for="">DESCRIPTION</label>
                    </div>
                    <div class="row">
                        <textarea name="description" rows="3" cols="100" class="form-control" id=""></textarea>
                    </div>
                    <div class="row">
                        <label for="">DATE DE DEBUT</label>
                    </div>
                    <div class="row">
                        <input type="date" name="date_debut" class="form-control">
                    </div>
                    <div class="row">
                        <label for="">DATE DE FIN</label>
                    </div>
                    <div class="row">
                        <input type="date" name="date_fin" id="" class="form-control">
                    </div>
                    

                    <div class="row justify-content-center mt-3">
                        <button class="btn btn-danger mr-3" type="reset">CANCEL</button>
                        <button class="btn btn-success" type="submit">AJOUTER</button>
                    </div>
                </form>
            </div>
            </div>
        </div>
    </div>
</body>
</html>