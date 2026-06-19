<?php
  require_once 'connexion.php';

  Class StagiaireModel {
     private $id_stagiaire;
     private $nom_stagiaire;
     private $prenom_stagiaire;
     private $email_stagiaire;
     private $date_naissance;
     private $mot_de_passe;
     private $id_formation;
     private $libelle;
     private $hash;

     private $con;
     private $tableName;
     private $idTable;
     private $idTable2;
     private $tableName2;
     private $nomTable;


     public function __construct(){
        $this->con= new connexion;
        $this->tableName= 'Stagiaire';
        $this->idTable= 'id_stagiaire';
        $this->idTable2 = 'id_formation';
        $this->tableName2 = 'Formation';
        $this->nomTable = 'libelle';
        
     }
      
     public function getIdStagiaire(){
        return $this->id_stagiaire;
     }
     public function setIdStagiaire($s){
        $this->id_stagiaire=$s;
     }

     public function getIdFormation(){
      return $this->id_formation;
     }
     public function setIdFormation($a){
      $this->id_formation = $a;
     }

     public function getLibelle(){
    return $this->libelle;
   }
   public function setLibelle($a){
    $this->libelle = $a;
   }

     public function getNomStagiaire(){
        return $this->nom_stagiaire;
     }

     public function setNomStagiaire($s){
        $this->nom_stagiaire=$s;
     }

     public function getPrenomStagiaire(){
        return $this->prenom_stagiaire;
     }

     public function setPrenomStagiaire($s){
        $this->prenom_stagiaire=$s;
     }

     public function getEmailStagiaire(){
        return $this->email_stagiaire;
     }

     public function setEmailStagiaire($s){
        $this->email_stagiaire=$s;
     }

     public function getDateStagiaire(){
        return $this->date_naissance;
     }

     public function setDateStagiaire($s){
        $this->date_naissance=$s;
     }

     public function getMotStagiaire(){
        return $this->mot_de_passe;
     }

     public function setMotStagiaire($s){
        $this->mot_de_passe=$s;
     }

    

     public function create(){
           $this->hash = password_hash($this->mot_de_passe,PASSWORD_DEFAULT);

           $statement = 'SELECT ' .$this->idTable2. ' FROM ' .$this->tableName2. ' WHERE ' .$this->nomTable. '=?';
           $dataStagiaire = array($this->libelle);
           $result = $this->con->response($statement,true, $dataStagiaire);
            
           $statement = 'INSERT INTO ' .$this->tableName. ' SET id_formation=?, nom=?, prenom=?, email=?, date_naissance=?, mot_de_passe=?';
           $dataStagiaire = array (
            $result->id_formation,
            $this->nom_stagiaire,
            $this->prenom_stagiaire,
            $this->email_stagiaire,
            $this->date_naissance,
            $this->hash
            
           );

           return $this->con->request($statement,null,$dataStagiaire);
     }

     public function find($id){
        $statement='SELECT * FROM ' .$this->tableName. ' WHERE ' .$this->idTable. "=?";
        $dataStagiaire = array (
            $id
        );
        return $this->con->response($statement,true,$dataStagiaire);
     }

     public function findAll(){
        $statement = 'SELECT f.libelle,s.id_stagiaire, s.nom, s.prenom, s.email, s.date_naissance  FROM ' .$this->tableName2. ' as f, ' .$this->tableName.  ' as s WHERE  f.id_formation = s.id_formation ';
        return $this->con->response($statement,false);
     }

     public function update($id_formation,$nom_stagiaire,$prenom_stagiaire,$email_stagiaire,$date_naissance,$id_stagiaire){
         $statement = 'UPDATE ' .$this->tableName. ' SET id_formation=?, nom=?, prenom=?, email=?, date_naissance=?  WHERE '.$this->idTable. '=?';
         $dataStagiaire= array(
            $id_formation,
            $nom_stagiaire,
            $prenom_stagiaire,
            $email_stagiaire,
            $date_naissance,
            $id_stagiaire
         ) ;
         return $this->con->request($statement,null,$dataStagiaire);
     }

     public function delete($id){
      $statement = 'DELETE FROM ' .$this->tableName. ' WHERE ' .$this->idTable. '=?';
      $dataStagiaire = array ($id);
      return $this->con->request($statement,true,$dataStagiaire);
     }

     public function findNom(){
      $statement = 'SELECT nom,prenom FROM '.$this->tableName;
      return $this->con->response($statement,false);
     }

     public function nbreStagiaires(){
      $statement = 'SELECT COUNT(DISTINCT id_stagiaire) AS nombre_stagiaires FROM Stagiaire';
      return $this->con->response($statement,true);
     }

     public function modifierMotDePasse($id_stagiaire, $nouveau_mdp) {
    // Étape de sécurité : hachage du mot de passe avant enregistrement
    $mdp_hache = password_hash($nouveau_mdp, PASSWORD_DEFAULT);
    
    $statement = "UPDATE Stagiaire SET mot_de_passe = ? WHERE id_stagiaire = ?";
    $data = array($mdp_hache, $id_stagiaire);
    
    return $this->con->request($statement, true, $data);
}
  }
?>