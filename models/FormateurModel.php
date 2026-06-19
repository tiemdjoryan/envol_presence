<?php
  require_once 'connexion.php';

  class FormateurModel {
     private $id_formateur;
     private $nom_formateur;
     private $prenom_formateur;
     private $email_formateur;
     private $specialite;
     private $telephone;
     private $mot_de_passe;
     private $hash;

     private $con;
     private $idTable;
     private $tableName;

     public function __construct(){
        $this->con=new Connexion;
        $this->idTable='id_formateur';
        $this->tableName='Formateur';
     }

     public function getIdFormateur(){
        return $this->id_formateur;
     }
     public function setIdFormateur($f){
        $this->id_formateur=$f;
     }
    public function getNomFormateur(){
        return $this->nom_formateur;
    }
    public function setNomFormateur($f){
        $this->nom_formateur=$f;
    }
    public function getPrenomFormateur(){
        return $this->prenom_formateur;
    }
    public function setPrenomFormateur($f){
        $this->prenom_formateur=$f;
    }
    public function getSpecialite(){
        return $this->specialite;
    }
    public function setSpecialite($f){
        $this->specialite=$f;
    }
    public function getEmailFormateur(){
        return $this->email_formateur;
    }
    public function setEmailFormateur($f){
        $this->email_formateur=$f;
    }
    public function getTelephone(){
        return $this->telephone;
    }
    public function setTelephone($f){
        $this->telephone=$f;
    }
     public function getMot(){
        return $this->mot_de_passe;
    }
    public function setMot($f){
        $this->mot_de_passe=$f;
    }

    public function create(){
        $this->hash = password_hash($this->mot_de_passe,PASSWORD_DEFAULT);
        
        $statement='INSERT INTO ' .$this->tableName. ' SET nom_formateur=?,
         prenom_formateur=?, email_formateur=?, specialite=?, telephone=?, mot_de_passe=?';
         
        $dataformateur = array (
            $this->nom_formateur,
            $this->prenom_formateur,
            $this->email_formateur,
            $this->specialite,
            $this->telephone,
            $this->hash
        );
        return $this->con->request($statement,null,$dataformateur);
    }

    public function update($nom_formateur,$prenom_formateur,$email_formateur,$specialite,$telephone,$id_formateur){
        $statement='UPDATE ' .$this->tableName. ' SET nom_formateur=?, prenom_formateur=?, email_formateur=?, specialite=?, telephone=? WHERE ' .$this->idTable. '=?';
        $dataformateur = array (
            $nom_formateur,
            $prenom_formateur,
            $email_formateur, 
            $specialite,
            $telephone,
            $id_formateur
        );
        return $this->con->request($statement,$this->id_formateur,$dataformateur);

    }

    public function find($id){
        $statement= 'SELECT * FROM ' .$this->tableName. ' WHERE ' .$this->idTable. '= ?';
        $dataformateur = array($id);
        return $this->con->response($statement,true,$dataformateur);
    }

    public function findAll(){
        $statement='SELECT nom_formateur,prenom_formateur,email_formateur,telephone,specialite,id_formateur FROM ' .$this->tableName ;
        return $this->con->response($statement,false);
    }

    public function delete($id){
        $statement = 'DELETE FROM ' .$this->tableName. ' WHERE ' .$this->idTable. '=?';
        $dataformateur  = array($id);
        return $this->con->request($statement,null,$dataformateur);
    }

    public function nbreFormateurs(){
      $statement = 'SELECT COUNT(DISTINCT id_formateur) AS nombre_formateurs FROM Formateur';
      return $this->con->response($statement,true);
     }
     

    
  }

?>