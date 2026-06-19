<?php
class Connexion {
   private $dns;
   private $user;
   private $password;
   private $pdo = null ;

   //initialisation les variables

   public function __construct(){
      $this->dns="mysql:host=localhost;
      dbname=Envol;
      charset=utf8mb4"; //définition su sytème d'encodage

      $this->user ="root";
      $this->password =""; 
   }
    

   //
   public function connexion(){
      try{ //récupération de l'erreur au cas où la fonction ne s'exécute pas
        $this->pdo = new PDO ($this->dns,$this->user,$this->password);
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        return $this->pdo;

      } catch(Exception $e){
          die ('erreur'.$e->getMessage()).'<br>'; //s'il y a une exception ça attrape l'exception et ça affiche l'erreur
      }
   }

     //Définir comment on va écrire nos requêtes 

   public function request($statement,$etat,$data = null)  {   //$statement contient la requête et $etat contient le statut de la requête
      $pdo = $this->connexion(); //on récupère la connexion 
      $query = $pdo->prepare($statement); //pour faire une requête on la prépare
      $result = false;

      if($data == null) {
          $result = $query->execute();
      }
      else {
        $result = $query->execute($data);
      }

      $id = 0;
      if($etat == null) {
         if($result == true) {
            $id = $pdo->lastInsertId(); //elle permet d'insérer la dernière requête après récupération de la connexion
         }
      }
      else {
         if($result == true){
            $id = $etat;
         }
      }
      return $id;      
    }

    public function response($statement,$once=true,$data=null) {
      $pdo = $this->connexion();
      $query = $pdo->prepare($statement);

         if ($data == null){
            $query->execute();
         }
         else {
            $query->execute($data);
         }
         $query->setFetchMode(PDO::FETCH_OBJ);

         if($once == true) { // si on veut cehrcher un seul élément
            return $query->fetch(); // fetch est une méthode qui permet de récupérer un seul élément
         }
         else {
            return $query->fetchAll(); // récupération d'un groupe d'éléments
         }
    }
} 

?>