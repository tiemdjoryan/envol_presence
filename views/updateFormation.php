<?php
   require_once '../Controllers/packagesFormation.php';
   $id=$_GET['id'];
   $formation = $formationmodel->find($id);
   require_once '../Models/FormateurModel.php';
   $formateurmodel = new FormateurModel();
   $formateurs = $formateurmodel->findAll(); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MODIFIER UNE FORMATION</title>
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
            color : blue;
        }
        .colonne{
            border : 3px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row my-5 py-5">
            <div class="col-md-3"></div>
            <div class="col-md-6 px-5 py-5 border rounded colonne">
                <div class="row titre mb-2"><h5 style="font-size:30px;">MODIFIER UNE FORMATION</h5></div>
                <form action="../controllers/FormationController.php?action=update" enctype="multipart/form-data" method="POST">
                    <div class="row">
                        <input type="hidden" name="id" value="<?= $_GET['id']?>" class="form-control">
                    </div>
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
                        <input type="text" name="libelle" value="<?= $formation->libelle?>" class="form-control">
                    </div>
                    <div class="row">
                        <label for="">DESCRIPTION</label>
                    </div>
                    <div class="row">
                        <textarea name="description" rows="3" value="<?= $formation->description_f?>" class="form-control" id=""></textarea>
                    </div>
                    <div class="row">
                        <label for="">DATE DE DEBUT</label>
                    </div>
                    <div class="row">
                        <input type="date" name="date_debut" value="<?= $formation->date_debut?>" class="form-control">
                    </div>
                    <div class="row">
                        <label for="">DATE DE FIN</label>
                    </div>
                    <div class="row">
                        <input type="date" name="date_fin" value="<?= $formation->date_fin?>" class="form-control">
                    </div>
                    

                    <div class="row justify-content-center mt-3">
                        <button class="btn btn-danger mr-3" type="reset">CANCEL</button>
                        <button class="btn btn-success" type="submit">MODIFIER</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>