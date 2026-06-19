<div class="row m-5 section active-section" id="dashboard">
                    <div class="col-md-3 p-3 ml-5 border shadow rounded carte">
                        <div class="row font-weight-bold justify-content-center text-success" style="font-size: 25px;">
                            <?= $arrivee->jours_presents; ?>
                        </div>
                        <div class="row text-secondary small justify-content-center">Jours présents</div>
                    </div>
                    <div class="col-md-3 p-3 ml-5 border shadow rounded carte">
                        <div class="row font-weight-bold justify-content-center text-danger" style="font-size: 25px;">
                            <?= $arriveemodel->nbreAbsences($id_stagiaire)->jours_absents;?>
                        </div>
                        <div class="row text-secondary small justify-content-center">Jours absents</div>
                    </div>
                    <div class="col-md-3 p-3 ml-5 border shadow rounded carte">
                        <div class="row font-weight-bold justify-content-center text-primary" style="font-size: 25px;">1</div>
                        <div class="row text-secondary small justify-content-center">Jours en retard</div>
                    </div>
                </div>

                <div class="row mx-3 my-3 rounded border shadow p-4">
                    <div class="col-md-3 font-weight-bold">Historique Récent</div>
                    <div class="col-md-7"></div>
                    <div class="col-md-2 mb-2">
                        <button class="btn btn-primary">
                            <a href="historique présence stagiaire.html" style="text-decoration: none;" class="text-light">Voir tout</a>
                        </button>
                    </div>

                    <table class="table-bordered  table table-sm">
                        <thead>
                            <tr>
                                <th>DATE</th>
                                <th>ARRIVEE</th>
                                <th>STATUT</th>
                            </tr>
                        </thead>
                        <tbody>                     
                                <?php if (!empty($historique_recent)): ?>
                                    <?php foreach ($historique_recent as $ligne): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($ligne->date_jour); ?></td>
                                            
                                            <td><?php echo !empty($ligne->arrivee) ? htmlspecialchars($ligne->arrivee) : '--'; ?></td>
                                            
                                            <td>
                                                <span class="badge <?php 
                                                    // Petite astuce bonus pour colorer tes badges en fonction du statut
                                                    if($ligne->statut == 'present') echo 'badge-success';
                                                    elseif($ligne->statut == 'RETARD') echo ' badge-warning';
                                                    else echo 'badge-danger';
                                                ?>">
                                                    <?php echo htmlspecialchars($ligne->statut); ?>
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="3" class="text-center">Aucun historique de pointage disponible.</td>
                                    </tr>
                                <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col-md-10"></div>
                    <div class="col-md-2 mb-3 text-right">
                        <a href="../controllers/ArriveeController.php?action=afficher">
                            <button type="button" id=""  class="btn btn-primary btn-md" >POINTER ICI</button>
                        </a> 
                    </div>
                </div>
                <!-- script>
                    $("a").click(function(){
                 
                 let page = $(this).data("target");
                 $(".section").removeClass("active");
                 $("#" + target).addClass("active");
            });
                </script> -->