<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'secretaire') {
    header('Location: ../views/login.php');
    exit();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>DÉTAIL DEMANDE</title>
    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../projet bootstrap/vendor/fonts/css/all.min.css">
</head>
<body >
<div class="container-fluid">
    <div class="row">
        <?php include_once 'sidebar_secretaire.php'; ?>
        <div class="col-md-9 ">
            <?php include_once 'header_stagiaire.php' ?>
            <!-- Titre -->
             <div class="p-5 mt-4 border rounded shadow bg-light">
                    <div class="row justify-content-center font-weight-bold mb-4 text-primary"
                        style="font-size: 27px;">
                        DÉTAIL DE LA DEMANDE
                    </div>

                    <!-- Infos demande -->
                    <table class="table table-bordered">
                        <tr>
                            <th style="width:40%">Stagiaire</th>
                            <td><?= htmlspecialchars($demande->nom . ' ' . $demande->prenom) ?></td>
                        </tr>
                        <tr>
                            <th>Date de la demande</th>
                            <td><?= date('d/m/Y', strtotime($demande->jour_demande)) ?></td>
                        </tr>
                        <tr>
                            <th>Motif</th>
                            <td><?= htmlspecialchars($demande->motif) ?></td>
                        </tr>
                        <tr>
                            <th>Date de permission</th>
                            <td><?= date('d/m/Y', strtotime($demande->date_permission)) ?></td>
                        </tr>
                        <tr>
                            <th>Durée estimée</th>
                            <td><?= htmlspecialchars($demande->estimation_duree) ?></td>
                        </tr>
                        <tr>
                            <th>Justification</th>
                            <td><?= htmlspecialchars($demande->description) ?></td>
                        </tr>
                        <tr>
                            <th>Statut actuel</th>
                            <td>
                                <?php if ($demande->statut === 'en_attente'): ?>
                                    <span class="badge badge-warning">EN ATTENTE</span>
                                <?php elseif ($demande->statut === 'acceptee'): ?>
                                    <span class="badge badge-success">ACCEPTÉE</span>
                                <?php else: ?>
                                    <span class="badge badge-danger">REFUSÉE</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>

                    <!-- Boutons action -->
                    <?php if ($demande->statut === 'en_attente'): ?>
                    <div class="row justify-content-center mt-4">
                        <a href="../controllers/DemandeController.php?action=accepter&id=<?= $demande->id_demande ?>"
                        class="btn btn-success mr-3">
                            <i class="fas fa-check"></i> Accepter
                        </a>
                        <a href="../controllers/DemandeController.php?action=refuser&id=<?= $demande->id_demande ?>"
                        class="btn btn-danger"
                        onclick="return confirm('Confirmer le refus ?')">
                            <i class="fas fa-times"></i> Refuser
                        </a>
                    </div>
                    <?php endif; ?>

                    <!-- Bouton retour -->
                    <div class="row justify-content-center mt-3">
                        <a href="../controllers/DemandeController.php?action=liste_secretaire"
                        class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Retour à la liste
                        </a>
                    </div>

                </div>
    </div></div>
</div>
</body>
</html>