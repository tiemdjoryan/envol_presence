<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'secretaire') {
    header('Location: ../views/login.php');
    exit();
}

require_once '../models/DemandeModel.php';
require_once '../models/ArriveeModel.php';
$demandeModel = new DemandeModel();
$arriveeModel = new ArriveeModel();
$demandes = $demandeModel->getDemandesEnAttente();


?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>DEMANDES DE PERMISSION</title>
    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../projet bootstrap/vendor/fonts/css/all.min.css">
</head>
<body >
<div class="container-fluid">
    <div class="row">
        <?php include_once 'sidebar_secretaire.php'; ?>
        <div class="col-md-9 border rounded bg-light">
          <?php include_once 'header_secretaire.php' ?>
          <div class="border shadow mt-4 p-4 rounded">
            <!-- Titre -->
            <div class="row justify-content-center font-weight-bold mb-4 text-primary"
                 style="font-size: 25px;">
                DEMANDES DE PERMISSION EN ATTENTE
            </div>

            <!-- Messages -->
            <?php if (isset($_GET['msg'])): ?>
                <div class="alert alert-success">
                    <?= htmlspecialchars($_GET['msg']) ?>
                </div>
            <?php endif; ?>

            <!-- Tableau -->
            <table class="table table-bordered table-hover table-sm">
                <thead class="thead">
                    <tr>
                        <th>#</th>
                        <th>Stagiaire</th>
                        <th>Date demande</th>
                        <th>Motif</th>
                        <th>Date permission</th>
                        
                        <th>Justification</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    
                    <?php if (empty($demandes)): ?>
                        <tr>
                            <td colspan="8" class="text-center">
                                Aucune demande en attente.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php $i = 1; foreach ($demandes as $d): ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= htmlspecialchars($d->nom . ' ' . $d->prenom) ?></td>
                            <td><?= date('d/m/Y', strtotime($d->jour_demande)) ?></td>
                            <td><?= htmlspecialchars($d->motif) ?></td>
                            <td><?= date('d/m/Y', strtotime($d->date_permission)) ?></td>
                            <td><?= htmlspecialchars($d->description) ?></td>
                            <td >
                                <span class ><?= htmlspecialchars($d->statut) ?></span>
                            </td>
                           <td class="text-center">
                             
                                <a href="../controllers/DemandeController.php?action=lire&&id=<?= $d->id_demande; ?>" 
                                class="btn btn-primary btn-sm">
                                <i class="fas fa-eye"></i>Lire</a>
                                
                                
                            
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