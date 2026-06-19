<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['id'])) {
    header('location:../views/login.php');
    exit();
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
    <script src="../../projet bootstrap/vendor/js/bootstrap.min.js"></script>
</head>
<body style=" min-height: 100vh;">
    <div class="container-fluid ">
        <div class="row ">
            <?php include_once 'sidebar_stagiaire.php'; ?>
            <div class="col-md-9">
                <?php include_once 'header_stagiaire.php' ?>
                <?php if(isset($erreur)): ?>
                    <div class="alert alert-danger"><?= $erreur; ?></div>
                <?php endif; ?>
                <?php if(isset($succes)): ?>
                    <div class="alert alert-success"><?= $succes; ?></div>
                <?php endif; ?>
                
                <div class="card shadow mt-5   ">
                    <div class="card-header bg-dark text-white font-weight-bold" style="font-size: 20px;">
                        <i class="fas fa-user-circle mr-2"></i> Mon Profil Personnel
                    </div>
                    <div class="card-body">
                        
                        <h5 class="text-primary mb-3">Informations Générales</h5>
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Nom</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($profil->nom); ?>" disabled>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold">Prénom</label>
                                <input type="text" class="form-control" value="<?= htmlspecialchars($profil->prenom); ?>" disabled>
                            </div>
                            <div class="col-md-12">
                                <label class="font-weight-bold">Adresse Email</label>
                                <input type="email" class="form-control" value="<?= htmlspecialchars($profil->email); ?>" disabled>
                            </div>
                        </div>

                        <hr>

                        <h5 class="text-danger mb-3">Sécurité & Mot de passe</h5>
                        <form action="../controllers/StagiaireController.php?action=changer_mdp" method="POST">
                            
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