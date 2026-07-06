<?php
  require_once 'connexion.php';

  Class DemandeModel {
    private $id_permission;
    private $motif;
    private $date_permission;
    private $estimation;
    private $description;
    private $id_stagiaire;
    private $id_demande;
    private $jour_demande;
    private $statut;

    private $con;
    private $table1;
    private $table2;
    private $table3;
    private $nomtable;


    function __construct(){
        $this->con = new Connexion ;
        $this->table1 = 'Permission';
        $this->table2 = 'Demande';
        $this->table3 = 'Stagiaire';
        $this->nomtable = 'nom';
    }

    public function getIdPermission(){
        return $this->id_permission;
    }

    public function setIdPermission($p){
        $this->id_permission = $p;
    }

    public function getMotif(){
        return $this->motif;
    }
    public function setMotif($p){
        $this->motif = $p;
    }

    public function getDate(){
        return $this->date_permission;
    }
    public function setDate($p){
        $this->date_permission = $p;
    }

    public function getEstimation (){
        return $this->estimation;
    }

    public function setEstimation($p){
        $this->estimation = $p;
    }

    public function setDescription($p){
        $this->description = $p;
    }

    public function setIdStagiaire($p){
        $this->id_stagiaire = $p;
    }
    public function setIdDemande($p){
        $this->id_demande = $p;
    }
    public function setJour_demande($p){
        $this->jour_demande= $p;
    }
    public function setStatut($p){
        $this->statut = $p;
    }

    public function creerDemande($motif,$date_permission,$estimation,$description,$id_stagiaire){
       
       $statement = 'INSERT INTO ' .$this->table1. ' SET motif=?, date_permission=?, estimation_duree=?, description=? ';
       $data = array(
        $motif,
        $date_permission,
        $estimation,
        $description
       );
       $this->con->request($statement,null,$data);

       $statement = 'SELECT MAX(id_permission) AS id_permission FROM ' .$this->table1;
       $result2 = $this->con->response($statement,true);
       
       $statement = 'INSERT INTO '.$this->table2. " SET jour_demande=CURDATE(), id_stagiaire=?, id_permission=?, statut= 'en_attente '";
       $data = array (
        $id_stagiaire,
        $result2->id_permission
       );
       return $this->con->request($statement,null,$data);
    }

    public function getDemandesEnAttente() {
    // Jointure entre demande, permission et stagiaire
    $statement = "SELECT 
                    d.id_demande,
                    d.jour_demande,
                    d.statut,
                    p.motif,
                    p.date_permission,
                    p.estimation_duree,
                    p.description,
                    s.nom,
                    s.prenom
                  FROM Demande d
                   JOIN Permission p ON d.id_permission = p.id_permission
                   JOIN Stagiaire s ON d.id_stagiaire = s.id_stagiaire
                  WHERE d.statut LIKE 'en_attente%'
                  ORDER BY d.jour_demande ASC";

    // On appelle la méthode de votre classe Connexion pour récupérer la liste
    return $this->con->response($statement, false); 
}

public function getDemandesRecentes() {
    // Jointure entre demande, permission et stagiaire
    $statement = "SELECT 
                    d.statut,
                    p.motif,
                    p.date_permission
                  FROM Demande d
                   JOIN Permission p ON d.id_permission = p.id_permission
                   JOIN Stagiaire s ON d.id_stagiaire = s.id_stagiaire
                  WHERE d.statut LIKE 'en_attente%'
                  ORDER BY d.jour_demande ASC
                  LIMIT 2";
    // On appelle la méthode de votre classe Connexion pour récupérer la liste
    return $this->con->response($statement, false); 
}

    public function getMesDemandes($id_stagiaire){
        $statement = 'SELECT d.id_demande, d.jour_demande, d.statut,
         p.motif, p.date_permission, p.estimation_duree,p.description
         FROM '.$this->table2. ' AS d
         JOIN Permission AS p ON d.id_permission = p.id_permission
         WHERE d.id_stagiaire = ?
         ORDER BY d.jour_demande DESC';
        
         $data = array($id_stagiaire);
         return $this->con->response($statement,false,$data);
    }

    public function repondre($id_demande,$statut){
        $statement = 'UPDATE ' .$this->table2. ' SET statut = ? 
        WHERE id_demande = ?';
        $data = array(
            $statut,
            $id_demande
        );
        return $this->con->request($statement,null,$data);
    }

    public function disparaitre (){
        $statement = 'SELECT p.*, d.* FROM Permission p
        JOIN Demande d ON p.id_permission = d.id_permission
        WHERE d.statut = 0';
        return $this->con->request($statement,null,false);
    }

    public function insererAbsencePermission($id_stagiaire, $date_permission) {
    $check = "SELECT COUNT(*) AS total FROM " . $this->table1 . "
              WHERE id_stagiaire = ? AND date_jour = ?";

    $result = $this->con->response($check, true,
                                   array($id_stagiaire, $date_permission));

    if ($result->total == 0) {
        $statement = "INSERT INTO " . $this->table1. "
                      SET heure        = '00:00:00',
                          date_jour    = ?,
                          statut       = 'absent_permission',
                          id_stagiaire = ?";

        $data = array($date_permission, $id_stagiaire);
        return $this->con->request($statement, null, $data);
    }
}

public function getDemandeById($id_demande) {
    $statement = "SELECT d.*, p.*,s.* 
                  FROM demande d
                  INNER JOIN permission p ON d.id_permission = p.id_permission
                  JOIN Stagiaire s ON d.id_stagiaire = s.id_stagiaire
                  WHERE d.id_demande = ?";
    $data = array($id_demande);
    
    return $this->con->response($statement, true, $data); // true pour récupérer une seule ligne
}

public function modifierStatutDemande($id_demande, $nouveau_statut) {
    // Attention : j'ajoute l'espace à 'acceptee ' ou 'refusee ' si ta base de données est configurée ainsi,
    // mais le plus propre est de stocker la chaîne brute. Ici on passe le statut reçu en paramètre.
    $statement = "UPDATE demande SET statut = ? WHERE id_demande = ?";
    
    $data = array($nouveau_statut, $id_demande);
    
    // On exécute la requête (renvoie true si ça a fonctionné)
    return $this->con->response($statement, true, $data); 
}

  }
  
