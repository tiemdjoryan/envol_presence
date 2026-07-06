<?php
    require_once "../controllers/packages.php";
    $stagiaire = $stagiairemodel->findAll();

    if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
 $id_secretaire = $_SESSION['user_id'];

 $role = $_SESSION['role']; // 'admin' ou 'secretaire'


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTE STAGIAIRES</title>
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
<body >
    <div class="container-fluid" >
        <div class="row  ">
             <?php if ($role === 'administrateur') {
                    include 'sidebar_admin.php';
                } else {
                    include 'sidebar_secretaire.php';
                } ?>
            <div class="col-md-9">
                <?php include_once 'header_secretaire.php' ?>
                <div class=" p-2 mt-5 border rounded shadow">
                <div class="row justify-content-center my-3 font-weight-bold text-primary" style="font-size: 30px;">LISTE DES STAGIAIRES</div>
                <table class="table table-bordered table-hover tablesearch table-sm">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>FORMATION</th>
                            <th>NOMS </th>
                            <th>PRENOMS</th>
                            <th>Email</th>                           
                            <th>Date de naissance</th>
                                                   
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                           $i=1 ;
                           foreach($stagiaire as $Stagiaire) {  ?>
                        <tr>
                            <td><?php echo $i++ ;?></td>
                            <td><?php echo $Stagiaire->libelle ;?></td>
                            <td><?php echo $Stagiaire->nom ;?></td>
                            <td><?php echo $Stagiaire->prenom ;?></td>
                            <td><?php echo $Stagiaire->email ;?></td>                           
                            <td><?php echo $Stagiaire->date_naissance ;?></td>
                            
                            <td>
                                <a href="updateStagiaire.php?id=<?= $Stagiaire->id_stagiaire?>">
                                    <button type="submit" class="btn btn-success btn-sm">MODIFIER</button>
                                </a>
                                <a href="../controllers/StagiaireController.php?action=delete&id=<?= $Stagiaire->id_stagiaire?>">
                                    <button type="submit" class="btn btn-danger btn-sm ">SUPPRIMER</button>
                                </a>
                            </td>
                        </tr>
                        
                        <?php } ?>
                    </tbody>
                </table>

                <div class="row justify-content-center my-3 ">
                    <a href="Ajouter stagiaire.php"><button class="btn btn-primary">AJOUTER</button></a>
                </div>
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