<div class="row pb-3 pt-2 shadow px-4 rounded " >
                    <div class="col-md-5 " >
                        <div class="row" style="font-size: 22px; font-weight: bold;color: rgb(59, 93, 229);">
                           <span style="font-size: 38px;">B</span> 
                           <span class="mt-3">IENVENUE SUR VOTRE PAGE </span>
                        </div>
                       <div class="row text-danger">
                         <i class="fas fa-calendar-alt pt-1 mr-3"></i>
                           <span><?php echo date('d/M/Y'); ?></span>
                        </div>
                    </div>
                    <div class="col-md-2 cl8"></div> 
                    <div class="col-md-5 text-right cl1">
                        <a href="../controllers/StagiaireController.php?action=mon_profil" style="text-decoration: none; color:black">
                            <span class="">
                                <i class="fas fa-user-circle fa-2x mr-2 mt-2"></i>
                            </span>
                        </a>
                        <span class="font-weight-bold mr-4"><?= $_SESSION['nom'].' '. $_SESSION['prenom'] ?></span>
                        
                    </div>
                    <div></div>
                </div>
                <script>
                     $('#showing').click(function(){
                 $('#mytoast').toast('show');
            });
                </script>