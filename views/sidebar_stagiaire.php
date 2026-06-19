            <div class="col-md-3 text-light pt-3 pb-5" style="background: linear-gradient(to right, rgb(37, 33, 97) );">
                <div class="row">
                    <div class="col-md-5"><img src="../../projet jquery/logo.jpg" class="img-fluid rounded-circle" width="100" alt=""></div>
                    <div class="col-md-7 pt-3 ">
                        <h5 class="text-light " style="font-size: 20px;">ENVOL LEARN </h5>
                        <span class="" style="color: rgb(193, 61, 61);"> AND TRAVEL</span>
                    </div>
                    
                </div>
                <hr class="bg-light">
                <div class="row ml-2">
                    <span class="text-light font-weight-bold ">MENU</span>
                </div>
                <div class="row m-3">
                    <a href="../views/mon dashboard stagiaire.php" style="text-decoration: none;" class="text-light active  " data-target="dashboard" >
                       <i class="fas fa-th-large text-primary mr-3 pt-1"></i>
                       <span>Tableau de bord</span>
                    </a>
                </div>
                <div class="row m-3">
                    <a href="../controllers/ArriveeController.php?action=historique_stagiaire" style="text-decoration: none;" class="text-light" data-target="mes_presences">
                       <i class="fas fa-calendar text-primary mr-3 pt-1"></i>
                        <span>Mes présences</span>
                    </a>
                </div>
                <div class="row m-3" >
                    <a href="../controllers/DemandeController.php?action=creer" style="text-decoration: none;" class="text-light" data-target="demande">
                      <i class="fas fa-envelope text-primary mr-3 pt-1"></i>
                      <span>Demande de permission</span>
                    </a>
                </div>
                <div class="row m-3">
                    <a href="../controllers/DemandeController.php?action=mes_demandes" style="text-decoration: none;" class="text-light" data-target="mes_permissions">
                      <i class="fas fa-clock text-primary mr-3 pt-1"></i>
                      <span>Mes permissions</span>
                    </a>
                </div>
                <hr class="bg-light">
                <div class="row text-light font-weight-bold ml-2">COMPTE</div>
                <div class="row m-3">
                    <a href="../controllers/StagiaireController.php?action=mon_profil" style="text-decoration: none;" class="text-light" data-target="mon_profil">
                      <i class="fas fa-user text-primary mr-3 pt-1"></i>
                       <span>Mon profil</span>
                    </a>
                </div>
                <hr class="bg-light ">
                <div class="row  ml-3 pt-3">
                    <a href="../controllers/logout.php" style="text-decoration: none;" class="text-light">
                        <i class="fas fa-sign-out-alt text-primary mr-3"></i>
                        Déconnexion
                    </a>
                    
                </div>
                
            </div>
            <script>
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
           
            </script>