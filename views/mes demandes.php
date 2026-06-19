<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
   }
  
  if(!isset($_SESSION['role']) || $_SESSION['role']!=='stagiaire'){
    header('location:../views/login.php');
    exit();
   }

   require_once '../controllers/DemandeController.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MES DEMANDES</title>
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
        .badge{
            padding: 5px 12px;
            border-radius : 20px;
            color : white;
            font-weight:bold;
        }
        .accept{
            background-color:green;
        }
        .refus{
            background-color:red;
        }
        .attente{
            background-color:black;
        }

        .box{
            box-shadow: 100px;
        }
    </style>
</head>
<body >
    <div class="container-fluid" >
        
        <div class="row mb-2">
            <?php include_once 'sidebar_stagiaire.php'; ?>
            <div class="col-md-9 bg-light" >
                <?php include_once 'header_stagiaire.php' ?>

                <div   class="p-4 rounded border mt-4  shadow" >
                <div class="row justify-content-center font-weight-bold  mt-3  " style="font-size: 30px">MES DEMANDES DE PERMISSION</div>
                <table class="table  tablesearch table-sm">
                    <thead class="thead-dark">
                        <tr>
                            <th>#</th>
                            <th>Date demande</th>
                            <th>Motif</th>
                            <th>Date permission</th>
                            <th>Durée estimée</th>
                            <th>Justification </th>                           
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody class="tbody-light">
                        <?php if(empty($demandes)): ?>
                        <tr colspan="8" class="text-center">
                            <td >Aucune demande pour l'instant</td>
                        </tr>
                        
                        <?php else: ?>
                            <?php $i=1;
                              foreach($demandes as $d): ?>
                        <tr>
                            <td><?php echo $i++ ; ?></td>
                            <td><?php echo $d->jour_demande ;?></td>
                            <td><?php echo $d->motif ;?></td>
                            <td><?php echo $d->date_permission ;?></td>
                            <td><?php echo $d->estimation_duree ;?></td>
                            <td><?php echo $d->description ;?></td>
                            <td>
                               <?php 
                                  $classe = '';
                                  if($d->statut == 'Acceptée' ) {$classe = 'accept';}
                                  elseif($d->statut == 'Refusée'){$classe = 'refus';}
                                  else{$classe = 'attente';}
                                ?> 
                            <span class="badge <?= $classe ?>"><?php echo $d->statut ;?></span>
                        </td>
                        </tr>
                           <?php endforeach;?>
                           <?php endif;?>
                    </tbody>
                </table>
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