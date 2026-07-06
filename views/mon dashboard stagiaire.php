<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
 $id_stagiaire = $_SESSION['user_id'];
 require_once '../models/ArriveeModel.php';
 $arriveemodel = new ArriveeModel();
 $arrivee = $arriveemodel->nbrePresence($id_stagiaire);
 $a = $arriveemodel->getPointageDuJour($id_stagiaire);
 $historique_recent = $arriveemodel->getHistoriqueRecent($id_stagiaire);
 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../projet bootstrap/vendor/fonts/css/all.min.css">
    <script src="../../projet bootstrap/vendor/jquery-ui-1.12.1/external/jquery/jquery.js"></script>
    <script src="../../projet bootstrap/vendor/js/jquery-ui.min.js"></script>
    <script src="../../projet bootstrap/vendor/js/bootstrap.min.js"></script>

    <style>
        .hr {
            color: white;
        }
        tr{
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            
             <?php include_once 'sidebar_stagiaire.php'; ?>
            <div class="col-md-9">
                <?php include_once 'header_stagiaire.php' ?>
                
                <?php require_once 'contain_stagiaire.php';?>
            </div>
        </div>
        </div>
    </div>
    <script>
        $(document).ready(function(){
         $('.carte').hover(function(){
                $(this).css({
                    'transform': 'translateY(-10px)',
                    'transition': 'all 0.3s ease',  
                });
            },
            function(){
                $(this).css({
                    'transform': 'translateY(0)',
                    'box-shadow': 'none'
                });
            });

        
            $('#pointer').click(function(){
                alert('Votre arrivé a été marqué. Vous aurez votre statut dans peu de temps ')
            });       
         });
    </script>
    <script>
                     $('#showing').click(function(){
                     $('#mytoast').toast('show');
                     });
                </script>
                
</body>
</html>