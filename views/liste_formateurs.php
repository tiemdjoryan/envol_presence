<?php
    require_once "../controllers/packagesFormateur.php";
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
    <title>LISTE DES FORMATEURS</title>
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
<body >
    <div class="container-fluid">
        
        <div class="row" >
            <?php include 'sidebar_admin.php' ?>

            <div class="col-md-9 pb-5" id="formulaire">
                <?php include 'header_stagiaire.php' ?>
                <div class="container mt-3 border-0 shadow py-3 bg-white" >
                    <div class="row text-center my-2 mt-2">
                        <div class="col-md-12 text-primary font-weight-bold" style="font-size: 30px;">LISTE DES FORMATEURS</div>
                    </div>
                
                    <table class="table table-bordered small " id="tablesearch">
                        <thead class="table-sm">
                            <tr class="font-weight-bold text-center justify-content-center">
                                <th ># </th>
                                <th>NOM </th>
                                <th>PRENOM</th>
                                <th> Email </th>
                                <th>Spécialité </th>
                                <th> Téléphone</th>
                                <th>Action </th>
                            </tr>
                        </thead>
                        <tbody class="table-sm">


                            <?php
                                $i=1;
                                foreach ($formateurs as $formateur) { ?>                       
                            <tr >
                                <td><?php echo $i++; ?></td>
                                <td><?php echo $formateur->nom_formateur; ?></td>
                                <td><?php echo $formateur->prenom_formateur; ?></td>
                                <td><?php echo $formateur->email_formateur; ?></td>
                                <td><?php echo $formateur->specialite; ?></td>
                                <td><?php echo $formateur->telephone; ?></td>
                                
                                <td class="table-sm">
                                    <a href="updateFormateur.php?id=<?=$formateur->id_formateur?>"><i class="fas fa-pen text-primary mr-3"></i></a>
                                    <a href="../controllers/FormateurController.php?action=delete&id=<?=$formateur->id_formateur?>"> <i class="fas fa-trash text-danger mr-3"></i></a>
                                    <i class="fas fa-sync-alt text-success"></i><span class="mx-1">
                                </td>
                            </tr>
                             <?php } ?>
                           
                        </tbody>   
                    </table>

                    <div class="row justify-content-center">
                        <a href="ajouter_formateur.php"><button class="btn btn-primary" type="button">AJOUTER </button></a>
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