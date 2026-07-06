<?php
// Il est recommandé de lancer la session dès le début si le script manipule les sessions
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../models/verificationTitre.php';
$usermodel = new UserModel();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Utilisation de trim() pour nettoyer les espaces superflus
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['mot_de_passe']) ? $_POST['mot_de_passe'] : '';

    // 1. Validation : On vérifie d'abord si les champs sont vides
    if (empty($email) || empty($password)) {
        $erreur = 'Veuillez remplir tous les champs';
        require_once '../views/login.php';
        exit(); // Toujours utiliser exit() après un require de vue pour stopper le script
    }

    // 2. On interroge le modèle seulement si l'email n'est pas vide
    $user = $usermodel->verifyLogin($email);
    
    // 3. Vérification de l'existence de l'utilisateur
    if (!$user) {
        $erreur = 'AUCUN COMPTE ASSOCIE';
        require_once '../views/login.php';
        exit();
    } 

    

    // 4. CORRECTION CRITIQUE : password_verify(mot_de_passe_clair, mot_de_passe_haché)
    if (!password_verify($password, $user->mot_de_passe)) {
        $erreur = "Mot de passe incorrect.";
        require_once '../views/login.php';
        exit();
    }

    // 5. Initialisation des variables de session (L'authentification a réussi)
    // Gestion dynamique de l'ID selon le rôle
    $role = $user->role;
    $idKey = 'id_' . $role;
    $_SESSION['user_id'] = $user->$idKey ?? null;
    $_SESSION['role'] = $role;
    
    // Récupération du nom et prénom avec l'opérateur de coalescence (??)
    $_SESSION['nom'] = $user->nom ?? $user->nom_formateur ?? $user->nom_admin ?? $user->nom_secretaire ?? 'Utilisateur';
    $_SESSION['prenom'] = $user->prenom ?? $user->prenom_formateur ?? $user->prenom_admin ?? $user->prenom_secretaire ?? '';

    // 6. Redirection selon le rôle
    switch ($role) {
        case 'stagiaire':
            header('Location: ../views/mon dashboard stagiaire.php'); // Attention aux espaces dans les noms de fichiers, c'est risqué sur le web !
            break;
        case 'formateur':
            header('Location: ../views/dashboard formateur.php');
            break;
        case 'administrateur':
            header('Location: ../views/dashboard admin.php');
            break;
        case 'secretaire':
            header('Location: ../views/dashboard secrétaire.php');
            break;
        default:
            header('Location: ../views/login.php');
            break;
    }
    exit();
} 

// Si ce n'est pas une requête POST, on affiche le formulaire de login
require_once '../views/login.php';
?>