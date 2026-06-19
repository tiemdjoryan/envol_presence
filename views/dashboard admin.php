<?php 
  require_once '../models/StagiaireModel.php';
  require_once '../models/FormateurModel.php';
  require_once '../models/SecretaireModel.php';
  $stagiairemodel = new StagiaireModel();
  $s = $stagiairemodel->nbreStagiaires();
  $formateurmodel = new FormateurModel();
  $secretairemodel = new SecretaireModel();
  if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DASHBOARD ADMINISTRATEUR</title>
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
            <?php include 'sidebar_admin.php'; ?>
            <div class="col-md-9">
                <?php include 'header_stagiaire.php' ?>
                <div class="row my-3 text-light mx-3 p-3 rounded-pill" style="background: linear-gradient(100deg, rgb(46, 35, 203),rgb(47, 47, 148));">
                    <div class="col-md-12">
                        <div class="row text-secondary font-weight-bold ml-2" ></div>
                        <div class="row justify-content-center" style="font-size: 25px; font-weight: bold;">
                            BIENVENUE SUR L'INTERFACE ADMINISTRATEUR
                        </div>
                        <div class="row ml-2 small"> </div>
                    </div>
                </div>

                <div class="row mx-3 my-3">
                    <div class="col-md-3 p-3 ml-5 border shadow rounded carte">
                        <div class="row font-weight-bold justify-content-center text-success" style="font-size: 25px;">
                            <?= $s->nombre_stagiaires; ?>
                        </div>
                        <div class="row text-secondary small justify-content-center">Stagiaires enregistrés</div>
                    </div>
                    <div class="col-md-3 p-3 ml-5 border shadow rounded carte">
                        <div class="row font-weight-bold justify-content-center text-danger" style="font-size: 25px;">
                            <?= $formateurmodel->nbreFormateurs()->nombre_formateurs; ?>
                        </div>
                        <div class="row text-secondary small justify-content-center">formateurs</div>
                    </div>
                    <div class="col-md-3 p-3 ml-5 border shadow rounded carte">
                        <div class="row font-weight-bold justify-content-center text-primary" style="font-size: 25px;">
                            <?= $secretairemodel->nbreSecretaires()->nombre_secretaires; ?>
                        </div>
                        <div class="row text-secondary small justify-content-center">secrétaires </div>
                    </div>
                </div>

                <div class="row ">
                    <div class="col-md-7 mx-3  rounded border shadow p-4">
                        <div class="row">
                          <div class="col-md-4 font-weight-bold">Stagiaires récents</div>
                          <div class="col-md-5"></div>
                          <div class="col-md-3 mb-2"><button class="btn btn-primary">Voir tout</button></div>

                          <table class="table-bordered  table table-sm">
                               <thead>
                                   <tr>
                                     <th>NOMS & PRENOMS</th>
                                     <th>FORMATION</th>
                                     <th>ETABLISSEMENT</th>
                                   </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>TIEMDJO BRANDOLPH</td>
                                    <td>Développement d'applications</td>
                                    <td >IUT-FV</td>
                                </tr>
                                <tr>
                                    <td>TEWALO ANGE </td>
                                    <td>Développement d'applications</td>
                                    <td >IUT-FV</td>
                                </tr>
                                <tr>
                                    <td>ANGE LESLIE</td>
                                    <td>Sécurité informatique</td>
                                    <td class="">IUT-FV</td>
                                </tr>
                                <tr>
                                   <td>FOSSO CHRISTIAN</td>
                                   <td>INFOGRAPHIE</td>
                                   <td >_</td>
                                </tr>

                              </tbody>
                         </table>
                        </div>
                        </div>
                     <div class="col-md-4 py-3 px-4 rounded shadow">
                        <div class="row mb-3 p-2 shadow rounded text-light justify-content-center" style="background: linear-gradient(20deg, blue,gray);">
                            FORMATEURS
                        </div>
                        <div class="row">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>NOM</th>
                                        <th>SPECIALITE</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Handersone</td>
                                        <td>Développement</td>
                                    </tr>
                                    <tr>
                                        <td>Julie</td>
                                        <td>Développement</td>
                                    </tr>
                                    <tr>
                                        <td>Rodrigue</td>
                                        <td>Réseau</td>
                                    </tr>

                                </tbody>
                            </table>
                        </div>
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
            $('#showing').click(function(){
                 $('#mytoast').toast('show');
            });
        });
    </script>
</body>
</html>