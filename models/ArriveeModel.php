<?php
require_once 'Connexion.php';

    class ArriveeModel {
        private $con;
            private $table = 'Arrivee';
        public function __construct() {
                $this->con = new Connexion();
            }

        public function dejaPointe($id_stagiaire) {
                $statement = "SELECT COUNT(*) AS total 
                            FROM " . $this->table . " 
                            WHERE id_stagiaire = ? 
                            AND date_jour = CURDATE()";

                $data   = array($id_stagiaire);
                $result = $this->con->response($statement, true, $data);
                return $result->total > 0;
            }

        public function determinerStatut() {
                $heure_actuelle = date('H:i:s');

                if ($heure_actuelle <= '08:05:00') {
                    return 'present';
                } elseif ($heure_actuelle <= '08:15:00') {
                    return 'retard';
                } elseif ($heure_actuelle <= '08:25:00') {
                    return 'puni';
                } else {
                    return 'absent';
                }
            }


        public function pointer($id_stagiaire) {
                $statut = $this->determinerStatut();

                $statement = "INSERT INTO " . $this->table . " 
                            SET heure     = NOW(),
                                date_jour = CURDATE(),
                                statut    = ?,
                                id_stagiaire = ?";

                $data = array($statut, $id_stagiaire);
                return $this->con->request($statement, null, $data);
            }


        public function getPointageDuJour($id_stagiaire) {
                $statement = "SELECT * FROM " . $this->table . " 
                            WHERE id_stagiaire = ? 
                            AND date_jour = CURDATE()";

                $data = array($id_stagiaire);
                return $this->con->response($statement, true, $data);
            }
       

        public function insererAbsencePermission($id_stagiaire, $date_permission) {

            // Vérifier qu'il n'y a pas déjà un pointage ce jour-là
            $check = "SELECT COUNT(*) AS total FROM " . $this->table . "
                    WHERE id_stagiaire = ? AND date_jour = ?";

            $result = $this->con->response($check, true, 
                                        array($id_stagiaire, $date_permission));

            // Si pas encore de pointage ce jour-là on insère
            if ($result->total == 0) {
                $statement = "INSERT INTO " . $this->table . "
                            SET heure        = '00:00:00',
                                date_jour    = ?,
                                statut       = 'absent_permission',
                                id_stagiaire = ?";

                $data = array($date_permission, $id_stagiaire);
                return $this->con->request($statement, null, $data);
            }
        }
            public function getHistoriqueStagiaire($id_stagiaire) {
            $statement = "SELECT * FROM " . $this->table . "
                        WHERE id_stagiaire = ?
                        ORDER BY date_jour DESC";

            $data = array($id_stagiaire);
            return $this->con->response($statement, false, $data);
        }

         public function getHistoriqueRecent($id_stagiaire) {
            $statement = "SELECT * FROM " . $this->table . "
                        WHERE id_stagiaire = ?
                        ORDER BY date_jour DESC 
                        LIMIT 5";

            $data = array($id_stagiaire);
            return $this->con->response($statement, false, $data);
        }

        public function nbrePresence($id_stagiaire){
            $statement = 'SELECT COUNT(statut) AS jours_presents FROM Arrivee 
                          WHERE id_stagiaire = ? AND statut = "present"';
            $data = array($id_stagiaire);
            return $this->con->response($statement,true,$data);
        }
        public function nbreAbsences($id_stagiaire){
            $statement = 'SELECT COUNT(statut) AS jours_absents FROM Arrivee 
                          WHERE id_stagiaire = ? AND statut = "absent"';
            $data = array($id_stagiaire);
            return $this->con->response($statement,true,$data);
        }
    }
?>