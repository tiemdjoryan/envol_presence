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
          <?php include_once 'header_stagiaire.php' ?>
          <div class="border shadow mt-4 p-4 rounded">
            <!-- Titre -->
            <div class="row justify-content-center font-weight-bold mb-4"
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
                <thead class="thead-dark">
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
                           <td class="">
                             <div class="row">
                                <a href="../controllers/DemandeController.php?action=valider_demande&status=Acceptée&id=<?= $d->id_demande; ?>" 
                                class="btn btn-success btn-sm">Accepter</a>
                                
                                <a href="../controllers/DemandeController.php?action=valider_demande&status=Refusée&id=<?= $d->id_demande; ?>" 
                                class="btn btn-danger btn-sm  ">Refuser</a>
                            </div>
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