<?php
  require_once '../models/SecretaireModel.php';
  $secretairemodel = new SecretaireModel();
  $secretaire = $secretairemodel->findAll();

  

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTE SECRETAIRES</title>
     <link rel="stylesheet" href="../../projet bootstrap/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../projet bootstrap/vendor/fonts/css/all.min.css">
    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/jquery-te-1.4.0.css">
    <script src="../../projet bootstrap/vendor/jquery-ui-1.12.1/external/jquery/jquery.js"></script>
    <script src="../../projet bootstrap/vendor/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/dataTables.bootstrap4.min.css">
    <script src="../../projet bootstrap/vendor/js/jquery.datatables.min.js"></script>
    <script src="../../projet bootstrap/vendor/js/dataTables.bootstrap4.min.js"></script>

    <style>
        td:nth-child(6){
            text-align: center;
        }
        th{
            text-align: center;
        }
    </style>
</head>
<body style="background: linear-gradient(20deg, rgb(0, 145, 255),rgb(255, 189, 200));">
    <div class="container-fluid" >
        <div class="row px-3 mt-5">
            
            <div class="col-md-12">
                <div class="row justify-content-center my-3 text-light font-weight-bold" style="font-size: 30px;">LISTE DES SECRETAIRES</div>
                <table class="table table-bordered table-hover tablesearch table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>NOMS </th>
                            <th>PRENOMS</th>
                            <th>Email</th>                                                                              
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                           $i=1 ;
                           foreach($secretaire as $S) {  ?>
                        <tr>
                            <td><?php echo $i++ ;?></td>
                            <td><?php echo $S->nom_secretaire ;?></td>
                            <td><?php echo $S->prenom_secretaire ;?></td>
                            <td><?php echo $S->email_secretaire ;?></td>                                                    
                            <td class="">
                                <a href="updateStagiaire.php?id=<?= $S->id_secretaire?>">
                                    <button type="submit" class="btn btn-success">MODIFIER</button>
                                </a>
                                <a href="../controllers/SecretaireController.php?action=supprimer&id=<?= $S->id_secretaire?>">
                                    <button type="submit" class="btn btn-danger">SUPPRIMER</button>
                                </a>
                            </td>
                        </tr>
                        
                        <?php } ?>
                    </tbody>
                </table>

                <div class="row justify-content-center my-3 ">
                    <a href="ajout_secretaire.php"><button class="btn btn-primary p-3">AJOUTER</button></a>
                </div>
            </div>
        </div>
    </div>
    <script>
        $(document).ready(function(){
            $('.tablesearch').DataTable();
        });
    </script>
</body>
</html>