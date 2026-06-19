<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
 $id_secretaire = $_SESSION['id'];
 require_once '../models/StagiaireModel.php';
 require_once '../models/DemandeModel.php';
 $stagiaire = new StagiaireModel();
 $s = $stagiaire->nbreStagiaires();
 $stagiaire_recent =  $stagiaire->findAll();
 $demande_model = new DemandeModel();
 $demande = $demande_model->getDemandesRecentes();
 
  ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DASHBOARD SECRETAIRE</title>
    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../projet bootstrap/vendor/fonts/css/all.min.css">
    <script src="../../projet bootstrap/vendor/jquery-ui-1.12.1/external/jquery/jquery.js"></script>
    <script src="../../projet bootstrap/vendor/js/jquery-ui.min.js"></script>
    <script src="../../projet bootstrap/vendor/js/bootstrap.min.js"></script>

    <style>
        td:nth-child(2){
            color: brown;
        }
        td:nth-child(3){
            color:goldenrod ;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <?php include_once 'sidebar_secretaire.php'; ?>
            <div class="col-md-9">
                <?php include_once 'header_stagiaire.php' ?>
                <div class="row my-3 text-light mx-3 p-3 rounded-pill" style="background: linear-gradient(100deg, rgb(46, 35, 203),rgb(47, 47, 148));">
                    <div class="col-md-12">
                        <div class="row text-secondary font-weight-bold ml-2" ></div>
                        <div class="row justify-content-center" style="font-size: 25px; font-weight: bold;">
                            BIENVENUE SUR L'INTERFACE SECRETAIRE
                        </div>
                        <div class="row ml-2 small"> </div>
                    </div>
                </div>
                <?php
                $nouveau_mot_de_passe = 'fankem123';
                  $hash = password_hash($nouveau_mot_de_passe, PASSWORD_DEFAULT); echo $hash; ?>

                <div class="row mx-3 my-3" id="autre">
                    <div class="col-md-5 p-3 ml-5 border shadow rounded carte">
                        <div class="row font-weight-bold justify-content-center text-success" style="font-size: 25px;">
                            <?php echo $s->nombre_stagiaires; ?>
                        </div>
                        <div class="row text-secondary small justify-content-center">Stagiaires enregistrés</div>
                    </div>
                    <div class="col-md-5 p-3 ml-5 border shadow rounded carte">
                        <div class="row font-weight-bold justify-content-center text-danger" style="font-size: 25px;">8</div>
                        <div class="row text-secondary small justify-content-center">permissions consultées</div>
                    </div>
                    
                </div>

                <div class="row ">
                    <div class="col-md-7 mx-3  rounded border shadow p-4" id="autre">
                        <div class="row">
                          <div class="col-md-4 font-weight-bold">Stagiaires récents</div>
                          <div class="col-md-5"></div>
                          <div class="col-md-3 mb-2">
                            <button class="btn btn-primary">
                                <a href="liste stagiaires.php" style="text-decoration: none;" class="text-light">Voir tout</a>
                            </button>
                        </div>

                          <table class="table-bordered  table table-sm">
                               <thead>
                                   <tr>
                                     <th>NOMS & PRENOMS</th>
                                     <th>FORMATION</th>
                                     
                                   </tr>
                                </thead> 
                                <tbody>
                                  <?php foreach($stagiaire_recent as $r) {  ?>
                                    <tr>
                                        <td><?php echo $r->nom.' '.$r->prenom; ?></td>
                                        <td><?php echo $r->libelle; ?></td>
                                    </tr>
                                <?php } ?>
                              </tbody>
                         </table>
                        </div>
                        </div>
                     <div class="col-md-4 py-3 px-4 rounded shadow" id="demande">
                        <div class="row mb-3 p-2 shadow rounded text-light justify-content-center" style="background: linear-gradient(20deg, blue,gray);">
                            DERNIERES DEMANDES
                            <div></div>
                        </div>
                        <?php foreach($demande as $d) {  ?>
                        <div class="row py-2 mb-3 rounded " style="background-color: rgb(122, 254, 232);">
                            <div class="col-md-8" style="color: rgb(74, 74, 211);"><?php echo $d->motif; ?> <br><span class="text-secondary small"><?php echo $d->date_permission; ?></span></div>
                            
                            <div class="col-md-3 py-3 text-success"><?php echo $d->statut; ?></div>
                        </div>
                        <?php } ?>
                     </div>   
                     
                </div>
            </div>   
        </div>
    </div>
    <script>
        $(document).ready(function(){
            $('a').hover(function(){
                $(this).css({
                    'transform':'translateX(15px)',
                    'transition':'all 0.5s ease',
                    
                });
            },
            function(){
                $(this).css({
                    'transform': 'translateX(0)',
                    'background-color':'none'
                });
            }
        );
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
            $('#showing').click(function() {
                 $('#mytoast').toast('show');
            });
        });
    </script>
</body>
</html>