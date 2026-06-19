<?php
  require_once 'connexion.php';

class UserModel {
    private $con;
    private $email;
    private $password;
    private $tables;

    public function __construct() {
        $this->con = new Connexion();
    }

    // Vérifie l'email et le mot de passe dans toutes les tables
    public function verifyLogin($email) {
        $tables = [
            'stagiaire' => [
                'table' => 'Stagiaire',
                'id' => 'id_stagiaire',
                'email' => 'email',
                'role' => 'stagiaire'
            ], 
            'administrateur' => [
                'table' => 'Administrateur',
                'id' => 'id_admin',
                'email' => 'email_admin',
                'role' => 'administrateur'
            ], 
            'secretaire' => [
                'table' => 'Secretaire',
                'id' => 'id_secretaire',
                'email' => 'email_secretaire',
                'role' => 'secretaire'
            ], 
            'formateur' => [
                'table' => 'Formateur',
                'id' => 'id_formateur',
                'email' => 'email_formateur',
                'role' => 'formateur'
            ],
         ];
        foreach ($tables as $table) {
            $statement= "SELECT *, '{$table['role']}' AS role  FROM {$table['table']} WHERE {$table['email']}  =:email ";
            $data = [':email'=>$email];
            $result =  $this->con->response($statement,true,$data); 
           
        if($result){
            return $result;
        }
     }
        return false; // Aucun match trouvé
    }
}
?>
