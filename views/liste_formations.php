<?php
    require_once "../controllers/packagesFormation.php";
    $formation = $formationmodel->findAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LISTE DES FORMATIONS</title>
    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../projet bootstrap/vendor/fonts/css/all.min.css">
    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/jquery-te-1.4.0.css">
    <script src="../../projet bootstrap/vendor/jquery-ui-1.12.1/external/jquery/jquery.js"></script>
    <script src="../../projet bootstrap/vendor/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/dataTables.bootstrap4.min.css">
    <script src="../../projet bootstrap/vendor/js/jquery.datatables.min.js"></script>
    <script src="../../projet bootstrap/vendor/js/dataTables.bootstrap4.min.js"></script>


    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/datatables.min.css"> 
</head>
<body class="py-5 my-5 ">
    <div class="container-fluid">
        

        <div class="row shadow" style="background-color: rgb(231, 204, 212);">
            <div class="col-md-1    "></div>

            <div class="col-md-10 pb-5" id="formulaire">
                <div class="container mt-3 border-0 shadow py-3 bg-white" >
                    <div class="row px-3" style="justify-content: right;">
                       <button type="button" onclick="reduire()" style="border: none;"> <i class="fas fa-angle-down"></i></button> 
                       <button type="button" onclick="fermer()" style="border: none;"><i class="fas fa-times ml-3"></i></button>
                    </div>
                    <hr>
                    <div class="row text-center my-2 mt-2">
                        <div class="col-md-12 text-primary"><h4>LISTE DES FORMATIONS</h4></div>
                    </div>
                    

                    <table class="table table-bordered small " id="tablesearch">
                        <thead class="table-sm">
                            <tr class="font-weight-bold text-center justify-content-center">
                                <th > # </th>
                                <th> ID formateur </th>
                                <th> LIBELLE </th>
                                <th> DESCRIPTION </th>
                                <th> DATE DE DEBUT </th>
                                <th> DATE DE FIN </th>
                                <th> ACTION </th>
                            </tr>
                        </thead>
                        <tbody class="table-sm">


                            <?php
                                $i=1;
                                foreach ($formation as $Formation):     ?>                       
                            <tr >
                                <td><?php echo $i++; ?></td>
                                <td><?php echo $Formation->nom_formateur; ?></td>
                                <td><?php echo $Formation->libelle; ?></td>
                                <td><?php echo $Formation->description_f;?></td>
                                <td><?php echo $Formation->date_debut;  ?></td>
                                <td><?php echo $Formation->date_fin;?></td>
                                <td class="table-sm">
                                    <a href="updateFormation.php?id=<?= $Formation->id_formation?>"><i class="fas fa-pen text-primary mr-3"></i></a>
                                    <a href="../controllers/FormationController.php?action=delete&id=<?= $Formation->id_formation?>"> <i class="fas fa-trash text-danger mr-3"></i></a>
                                    <i class="fas fa-sync-alt text-success"></i><span class="mx-1">
                                </td>
                            </tr>
                             <?php endforeach; ?>
                           
                        </tbody>   
                    </table>

                    <div class="row justify-content-center">
                        <a href="CreateFormation.php"><button class="btn btn-success" type="button">AJOUTER </button></a>
                    </div>

                    
                </div>
                
            </div>
        </div>
    </div>
    <script>
    $(document).ready(function(){
            
            $("#arrowprestataire").click(function(){
                $("#sousmenu").toggle();
                $(this).toggleClass('fa-angle-down fa-angle-right');
            });
            $('#tablesearch').DataTable();
            $('#togglesidebar').click(function(){
                $('.bsidebar').nextAll().toggle();
                $('#sidebar').toggleClass('col-md-2 col-md-1');
                $('#contenu').toggleClass('col-md-10 col-md-11');
                $('.bsidebar').toggleClass('fa-1x fa-2x',500);

            });

             } );
             function reduire(){
                $('#tablesearch').toggle();
            }
            
            function fermer(){
                $('#formulaire').hide();
            }
        </script>
</body>
</html>