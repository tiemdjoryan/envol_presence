<?php
   require_once 'connexion.php';
   
   Class FormationModel {
    private $id_formation;
    private $libelle;
    private $description;
    private $date_debut;
    private $date_fin;
    private $id_formateur;
    private $nom_formateur;

    private $con;
    private $idTable;
    private $tableName;
    private $tableName2;
    private $idTable2;
    private $nomTable;
    private $nom_formation;
  

   function __construct(){
    $this->con = new Connexion;
    $this->idTable = 'id_formation';
    $this->tableName = 'formation';
    $this->idTable2 = 'id_formateur';
    $this->tableName2 = 'formateur';
    $this->nomTable = 'nom_formateur';
    $this->nom_formation = 'libelle';
   }

   public function getIdFormation(){
     return $this->id_formation;
   }
   public function setIdFormation($a){
     $this->id_formation = $a;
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

   public function getLibelle(){
    return $this->libelle;
   }
   public function setLibelle($a){
    $this->libelle = $a;
   }

   public function getDescription(){
    return $this->description;
   }
   public function setDescription($a){
     $this->description = $a;
   }

   public function getDatedebut(){
    return $this->date_debut;
   }
   public function setDatedebut($a){
    $this->date_debut = $a;
   }

   public function getDatefin(){
    return $this->date_fin;
   }
   public function setDatefin($a){
    $this->date_fin = $a;
   }


   public function create(){
    $statement = 'SELECT ' .$this->idTable2. ' FROM ' .$this->tableName2. ' WHERE ' .$this->nomTable. '=?';
    $dataformation = array (
        $this->nom_formateur
    );
    $result = $this->con->response($statement,true,$dataformation);

    $statement = 'INSERT INTO ' .$this->tableName. ' SET id_formateur=?, libelle=?, description_f=?, date_debut=?, date_fin=?' ;
    $dataformation = array (
        $result->id_formateur,
        $this->libelle,
        $this->description,
        $this->date_debut,
        $this->date_fin
    );
    return $this->con->request($statement,null,$dataformation);
   }

   public function find($id){
    $statement = 'SELECT * FROM ' .$this->tableName. ' WHERE ' .$this->idTable. '=?';
    $dataformation = array($id);
    return $this->con->response($statement,true,$dataformation);
   }

   public function findAll(){
    $statement = 'SELECT nom_formateur, formation.*   FROM ' .$this->tableName2. " , " .$this->tableName. " WHERE formateur.id_formateur  = formation.id_formateur" ;
    return $this->con->response($statement,false);
   }

   public function update($id_formateur,$libelle,$description,$date_debut,$date_fin,$id_formation){
    $statement= 'UPDATE ' .$this->tableName. ' SET id_formateur=?, libelle=?, description_f=?, date_debut=?, date_fin=? WHERE ' .$this->idTable. "=?";
    $dataformation = array (
        $id_formateur,
        $libelle,
        $description,
        $date_debut,
        $date_fin,
        $id_formation  
    );
    return $this->con->request($statement,$this->id_formation,$dataformation);
   }

   public function delete($id){
      $statement = 'DELETE FROM ' .$this->tableName. ' WHERE '.$this->idTable. '=?';
      $dataformation = array ($id);
      return $this->con->request($statement,null,$dataformation);
   }

   public function findNom(){
      $statement = 'SELECT ' .$this->nom_formation. ' FROM ' .$this->tableName;
      return $this->con->response($statement,false);
   }

 }

?>