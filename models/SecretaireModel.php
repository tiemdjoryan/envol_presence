<?php
  require_once 'connexion.php';

  class SecretaireModel {
    private $id_secretaire;
    private $nom_secretaire;
    private $prenom_secretaire;
    private $email;
    private $mot_de_passe;
    private $id_permission;

    private $con;
    private $tableName1;
    private $idTable1;
    private $tableName2;
    private $idTable2;

    public function __construct(){
        $this->con = new Connexion();
        $this->tableName1 = 'Secretaire';
        $this->idTable1 = 'id_secretaire';
        $this->tableName2 = 'Permission';
        $this->idTable2 = 'id_permission';      
    }

    public function getIdSecretaire(){
        return $this->id_secretaire;
    }
    public function setIdSecretaire($f){
        $this->id_secretaire = $f;
    }
    public function getNomSecretaire(){
        return $this->nom_secretaire;
    }
    public function setNomSecretaire($f){
        $this->nom_secretaire = $f;
    }
    public function getPrenomSecretaire(){
        return $this->prenom_secretaire;
    }
    public function setPrenomSecretaire($f){
        $this->prenom_secretaire = $f;
    }
    public function getMot(){
        return $this->mot_de_passe;
    }
    
    // Un seul hachage propre ici
    public function setMot($f){
        $this->mot_de_passe = password_hash($f, PASSWORD_DEFAULT);
    }
    
    // Correction du nom de la propriété pour la cohérence
    public function getEmailSecretaire(){
        return $this->email;
    }
    public function setEmailSecretaire($f){
        $this->email = $f;
    }

    public function create(){
        // Plus de double hachage, on utilise directement $this->mot_de_passe qui est déjà haché via le setter
        $statement = 'INSERT INTO ' .$this->tableName1. ' SET nom_secretaire=?, prenom_secretaire=?, email_secretaire=?, mot_de_passe=?';
        $data = array (
            $this->nom_secretaire,
            $this->prenom_secretaire,
            $this->email,
            $this->mot_de_passe
        );
        return $this->con->request($statement, null, $data);
    }

    public function findAll(){
        $statement = 'SELECT * FROM ' .$this->tableName1;
        return $this->con->response($statement, false);
    }

    public function findById($id_secretaire){
        // Correction : tableName -> tableName1
        $statement = 'SELECT * FROM ' .$this->tableName1. ' WHERE id_secretaire=?';
        $data = array ($id_secretaire);
        return $this->con->response($statement, true, $data);
    }

    public function update($id_secretaire, $nom_secretaire, $prenom_secretaire, $email){
       $statement = 'UPDATE ' .$this->tableName1. ' SET nom_secretaire=?, prenom_secretaire=?, email_secretaire=? WHERE id_secretaire=?';
       
       // CORRECTION : L'ordre doit correspondre STRICTEMENT aux points d'interrogation du SET puis du WHERE
       $data = array(
        $nom_secretaire,
        $prenom_secretaire,
        $email,
        $id_secretaire
       );
       return $this->con->request($statement, null, $data);
    }

    public function delete($id_secretaire){
        $statement = 'DELETE FROM ' .$this->tableName1. ' WHERE id_secretaire=?';
        return $this->con->request($statement, null, array($id_secretaire));
    }

    public function nbreSecretaires(){
      $statement = 'SELECT COUNT(DISTINCT id_secretaire) AS nombre_secretaires FROM Secretaire';
      return $this->con->response($statement,true);
     }

     public function modifierMotDePasse($id, $nouveau_mdp) {
    // Étape de sécurité : hachage du mot de passe avant enregistrement
    $mdp_hache = password_hash($nouveau_mdp, PASSWORD_DEFAULT);
    
    $statement = "UPDATE Secretaire SET mot_de_passe = ? WHERE id_secretaire = ?";
    $data = array($mdp_hache, $id);
    
    return $this->con->request($statement, true, $data);
}
  }
?>