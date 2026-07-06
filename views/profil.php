<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['role'])) {
    header('location:../views/login.php');
    exit();
}

$role = $_SESSION['role'];

// ============================================
// VÉRIFICATION DE $profil
// ============================================
if (!isset($profil) || $profil === false || $profil === null) {
    $profil = new stdClass();
    $profil->nom = 'Utilisateur';
    $profil->prenom = 'Inconnu';
    $profil->email = 'email@exemple.com';
    $profil->mot_de_passe = '';
    $profil->nom_secretaire = 'Utilisateur';
    $profil->prenom_secretaire = 'Inconnu';
    $profil->email_secretaire = 'email@exemple.com';
    $profil->nom_stagiaire = 'Utilisateur';
    $profil->prenom_stagiaire = 'Inconnu';
    $profil->email_stagiaire = 'email@exemple.com';
    $profil->nom_formateur = 'Utilisateur';
    $profil->prenom_formateur = 'Inconnu';
    $profil->email_formateur = 'email@exemple.com';
    $profil->nom_admin = 'Utilisateur';
    $profil->prenom_admin = 'Inconnu';
    $profil->email_admin = 'email@exemple.com';
}

// ============================================
// INCLUSION DES SIDEBARS ET HEADERS
// ============================================
switch ($role) {
    case 'stagiaire':
        include_once 'sidebar_stagiaire.php';
        include_once 'header_stagiaire.php';
        $nom = $profil->nom_stagiaire ?? $profil->nom ?? 'Inconnu';
        $prenom = $profil->prenom_stagiaire ?? $profil->prenom ?? 'Inconnu';
        $email = $profil->email_stagiaire ?? $profil->email ?? 'email@exemple.com';
        $action = '../controllers/StagiaireController.php?action=changer_mdp';
        break;
    
    case 'secretaire': ?> 
    <div class="row">
       <?php include_once 'sidebar_secretaire.php'; ?>
        
        <div class="col-md-9"><?php include_once 'header_secretaire.php'; ?>
   
        
        <?php
        $nom = $profil->nom_secretaire ?? $profil->nom ?? 'Inconnu';
        $prenom = $profil->prenom_secretaire ?? $profil->prenom ?? 'Inconnu';
        $email = $profil->email_secretaire ?? $profil->email ?? 'email@exemple.com';
        $action = '../controllers/SecretaireController.php?action=changer_mdp';
        break; ?>
        </div>
        </div> 
    <?php 
    case 'formateur':
        include_once 'sidebar_formateur.php';
        include_once 'header_stagiaire.php';
        $nom = $profil->nom_formateur ?? $profil->nom ?? 'Inconnu';
        $prenom = $profil->prenom_formateur ?? $profil->prenom ?? 'Inconnu';
        $email = $profil->email_formateur ?? $profil->email ?? 'email@exemple.com';
        $action = '../controllers/FormateurController.php?action=changer_mdp';
        break;

    case 'administrateur':
        include_once 'sidebar_addmin.php';
        include_once 'header_stagiaire.php';
        $nom = $profil->nom_admin ?? $profil->nom ?? 'Inconnu';
        $prenom = $profil->prenom_admin ?? $profil->prenom ?? 'Inconnu';
        $email = $profil->email_admin ?? $profil->email ?? 'email@exemple.com';
        $action = '../controllers/AdminController.php?action=changer_mdp';
        break;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil</title>
    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../projet bootstrap/vendor/fonts/css/all.min.css">
    <script src="../../projet bootstrap/vendor/jquery-ui-1.12.1/external/jquery/jquery.js"></script>
    <script src="../../projet bootstrap/vendor/js/jquery-ui.min.js"></script>
    <script src="../../projet bootstrap/vendor/js/bootstrap.min.js"></script>
</head>
<body style="min-height: 100vh;">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-9">
               
                <?php if (isset($erreur)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
                <?php endif; ?>
                <?php if (isset($succes)): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
                <?php endif; ?>
                
                <div class="card shadow mt-5">
                    <div class="card-header bg-dark text-white font-weight-bold" style="font-size: 20px;">
                        <i class="fas fa-user-circle mr-2"></i> Mon Profil Personnel
                    </div>
                    <div class="card-body">
                        
                        <h5 class="text-primary mb-3">Informations Générales</h5>
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Nom</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($nom ?? 'Inconnu') ?>" disabled>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Prénom</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($prenom ?? 'Inconnu') ?>" disabled>
                            </div>
                            <div class="col-md-12">
                                <label class="font-weight-bold">Adresse Email</label>
                                <input type="email" class="form-control" value="<?= htmlspecialchars($email ?? 'email@exemple.com') ?>" disabled>
                            </div>
                        </div>

                        <hr>

                        <h5 class="text-danger mb-3">Sécurité & Mot de passe</h5>
                        <form action="<?= $action ?>" method="POST">
                            
                            <div class="form-group">
                                <label>Ancien mot de passe</label>
                                <input type="password" name="ancien_mdp" class="form-control" required placeholder="Entrez votre mot de passe actuel">
                            </div>
                            
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label>Nouveau mot de passe</label>
                                    <input type="password" name="nouveau_mdp" class="form-control" required placeholder="Minimum 6 caractères">
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Confirmer le nouveau mot de passe</label>
                                    <input type="password" name="confir_mdp" class="form-control" required placeholder="Répétez le nouveau mot de passe">
                                </div>
                            </div>

                            <div class="text-right mt-3">
                                <button type="submit" class="btn btn-danger font-weight-bold shadow-sm">
                                    <i class="fas fa-key mr-1"></i> Mettre à jour le mot de passe
                                </button>
                            </div>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>