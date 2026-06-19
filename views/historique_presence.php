<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'stagiaire') {
    header('Location: ../views/login.php');
    exit();
}

require_once '../models/ArriveeModel.php';
$arriveeModel = new ArriveeModel();
$id_stagiaire = $_SESSION['id'];
$historique   = $arriveeModel->getHistoriqueStagiaire($id_stagiaire);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>HISTORIQUE PRÉSENCES</title>
    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../projet bootstrap/vendor/fonts/css/all.min.css">
    <script src="../../projet bootstrap/vendor/jquery-ui-1.12.1/external/jquery/jquery.js"></script>
    <script src="../../projet bootstrap/vendor/js/jquery-ui.min.js"></script>
    <script src="../../projet bootstrap/vendor/js/bootstrap.min.js"></script>
</head>
<body >
<div class="container-fluid">
    <div class="row">
        <?php include_once 'sidebar_stagiaire.php'; ?>
        <div class="col-md-9  section" id="mes_presences" *>
            <?php include_once 'header_stagiaire.php' ?>
            <!-- Titre -->
           <div class="mt-4 p-4 border rounded bg-light shadow">
            <div class="row justify-content-center font-weight-bold mb-4"
                 style="font-size: 25px;">
                HISTORIQUE DE MES PRÉSENCES
            </div>

            <!-- Nom stagiaire -->
            <div class="row justify-content-center mb-4">
                <h5><?= $_SESSION['nom'] . ' ' . $_SESSION['prenom'] ?></h5>
            </div>

            <!-- Bouton retour -->
            

            <!-- Tableau historique -->
            <table class="table table-bordered table-hover table-sm">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Heure d'arrivée</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($historique)): ?>
                        <tr>
                            <td colspan="4" class="text-center">
                                Aucun pointage enregistré pour le moment.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $i = 1; foreach ($historique as $h): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= date('d/m/Y', strtotime($h->date_jour)) ?></td>
                            <td>
                                <?php if ($h->statut === 'absent'): ?>
                                    <span style="color:#718096;">—</span>
                                <?php else: ?>
                                    <?= date('H\hi', strtotime($h->heure)) ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($h->statut === 'present'): ?>
                                    <span class="badge badge-success">PRÉSENT</span>
                                <?php elseif ($h->statut === 'retard'): ?>
                                    <span class="badge badge-warning">PRÉSENT — RETARD</span>
                                <?php elseif ($h->statut === 'puni'): ?>
                                    <span class="badge badge-danger">PUNI</span>
                                <?php elseif ($h->statut === 'absent_permission'): ?>
                                    <span class="badge badge-info">ABSENT — PERMISSION</span>
                                <?php else: ?>
                                    <span class="badge badge-secondary">ABSENT</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
           </div>
        </div>
    </div>
</div>
</body>
</html>