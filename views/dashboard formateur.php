<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DASHBOARD FORMATEUR</title>
     <link rel="stylesheet" href="../../projet bootstrap/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../projet bootstrap/vendor/fonts/css/all.min.css">
    <script src="../../projet bootstrap/vendor/jquery-ui-1.12.1/external/jquery/jquery.js"></script>
    <script src="../../projet bootstrap/vendor/js/jquery-ui.min.js"></script>
    <script src="../../projet bootstrap/vendor/js/bootstrap.min.js"></script>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-3 text-light pt-3 pb-5" style="background: linear-gradient(to right, rgb(37, 33, 97) );">
                <div class="row">
                    <div class="col-md-5"><img src="../../projet jquery/logo.jpg" class="img-fluid rounded-circle" width="100" alt=""></div>
                    <div class="col-md-7 pt-3 ">
                        <h5 class="text-light " style="font-size: 20px;">ENVOL LEARN </h5>
                    <span class="text-secondary"> AND TRAVEL</span>
                    </div>
                    
                </div>
                <hr class="bg-light">
                <div class="row ml-2">
                    <span class="text-secondary ">MENU</span>
                </div>
                <div class="row m-3">
                    <a href="" style="text-decoration: none;" class="text-light">
                       <i class="fas fa-th-large text-primary mr-3 pt-1"></i>
                       <span>Tableau de bord</span>
                    </a>
                </div>
                <div class="row m-3">
                    <a href="" style="text-decoration: none;" class="text-light">
                       <i class="fas fa-calendar text-primary mr-3 pt-1"></i>
                        <span>Historique des séances </span>
                    </a>
                </div>
                <div class="row m-3" >
                    <a href="liste stagiaires.php" style="text-decoration: none;" class="text-light">
                      <i class="fas fa-list text-primary mr-3 pt-1"></i>
                      <span>Liste des stagiaires</span>
                    </a>
                </div>
                
                <hr class="bg-light">
                <div class="row text-secondary ml-2">COMPTE</div>
                <div class="row m-3">
                    <a href="" style="text-decoration: none;" class="text-light">
                      <i class="fas fa-user text-primary mr-3 pt-1"></i>
                       <span>Mon profil</span>
                    </a>
                </div>
                <hr class="bg-light ">
            </div>

            <div class="col-md-9">
                <div class="row pb-4 pt-3 shadow px-4 rounded " >
                    <div class="col-md-3 " >
                       <div class="row font-weight-bold" style="color: rgb(52, 52, 151);"><span >Tableau de bord</span></div>
                       <div class="row">
                         <i class="fas fa-calendar-alt pt-1 mr-1"></i>
                           <span>   Date du Jour</span>
                        </div>
                       
                    </div>
                    <div class="col-md-5"></div>
                    <div class="col-md-4 text-right ">
                        <a href="../controllers/logout.php"><button class="btn btn-danger "><i class="fas fa-sign-out-alt mr-2"></i>Déconnexion</button></a>
                        <button class="btn btn-outline-dark" id="showing"><i class="fas fa-bell"></i></button>
                         <div class="toast" id="mytoast" data-autohide="false">
                            <div class="toast-header">
                                <span class="mr-auto">Notifications</span>
                                <button type="button" data-dismiss="toast">&times;</button>

                            </div>
                            <div class="toast-body">Aucune notification</div>
                        </div>
                    </div>
                </div>

                <div class="row my-3 text-light mx-3 p-3 rounded-pill" style="background: linear-gradient(100deg, rgb(46, 35, 203),rgb(47, 47, 148));">
                    <div class="col-md-12">
                        <div class="row text-secondary font-weight-bold ml-2" ></div>
                        <div class="row justify-content-center" style="font-size: 25px; font-weight: bold;">
                            BIENVENUE SUR L'INTERFACE FORMATEUR
                        </div>
                        <div class="row ml-2 justify-content-center"> 
                            <span>Formateur en </span>
                            <span class="text-primary ml-2">Développement d'applications</span>
                        </div>
                    </div>
                </div>

                <div class="row mx-3 my-3">
                    <div class="col-md-3 p-3 ml-5 border shadow rounded carte">
                        <div class="row font-weight-bold justify-content-center text-success" style="font-size: 25px;">10</div>
                        <div class="row text-secondary small justify-content-center">Stagiaires enregistrés</div>
                    </div>
                    <div class="col-md-3 p-3 ml-5 border shadow rounded carte">
                        <div class="row font-weight-bold justify-content-center text-danger" style="font-size: 25px;">5</div>
                        <div class="row text-secondary small justify-content-center">Séances réalisées</div>
                    </div>
                    <div class="col-md-3 p-3 ml-5 border shadow rounded carte">
                        <div class="row font-weight-bold justify-content-center text-primary" style="font-size: 25px;">8</div>
                        <div class="row text-secondary small justify-content-center">Séances restantes</div>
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
                                     <th>ETABLISSEMENT</th>
                                   </tr>
                                </thead>
                                <tbody>
                                <tr>
                                    <td>TIEMDJO BRANDOLPH</td>
                                    <td >IUT-FV</td>
                                </tr>
                                <tr>
                                    <td>TEWALO ANGE </td>
                                    
                                    <td >IUT-FV</td>
                                </tr>
                                <tr>
                                    <td>ANGE LESLIE</td>
                                    
                                    <td class="">IUT-FV</td>
                                </tr>
                                <tr>
                                   <td>FOSSO CHRISTIAN</td>
                                   
                                   <td >_</td>
                                </tr>

                              </tbody>
                         </table>
                        </div>
                        </div>
                     <div class="col-md-4 py-3 px-4 rounded shadow">
                        <div class="row mb-3 p-2 shadow rounded text-light justify-content-center" style="background: linear-gradient(20deg, blue,gray);">
                            PROCHAINES SEANCES
                            <div></div>
                        </div>
                        <div class="row py-2 rounded " style="background-color: rgb(122, 254, 232);">
                            <div class="col-md-8" style="color: rgb(74, 74, 211);">Module Modélisation  <br>
                                <span class="text-secondary small">
                                    <i class="fas fa-calendar text-primary mr-3"></i>21/04/2026
                                </span>
                            </div>
                            
                            <div class="col-md-3 py-3 text-success"></div>
                        </div>
                        <div class="row py-2 rounded my-3" style="background-color: rgb(122, 254, 232);">
                            <div class="col-md-8" style="color: rgb(74, 74, 211);">Module PHP <br>
                                <span class="text-secondary small">
                                    <i class="fas fa-calendar text-primary mr-3"></i>25/05/2026
                                </span>
                            </div>
                            
                            <div class="col-md-3 py-3 text-success"></div>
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