<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'stagiaire') {
    header('Location: ../views/login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>POINTAGE</title>
    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../projet bootstrap/vendor/fonts/css/all.min.css">
</head>
<body >
<div class="container-fluid">
    <div class="row">
        <?php include_once 'sidebar_secretaire.php'; ?>
        <div class="col-md-9 ">
        <?php include_once 'header_stagiaire.php' ?>
        <div class="p-5 border rounded shadow mt-5">
            <div class="row justify-content-center font-weight-bold mb-4 "
                    style="font-size: 25px;">
                    POINTAGE DE PRÉSENCE
            </div>

                <!-- Nom du stagiaire -->
                <div class="row justify-content-center mb-3">
                    <h5><?= $_SESSION['nom'] . ' ' . $_SESSION['prenom'] ?></h5>
                </div>

                <!-- Heure actuelle -->
                <div class="row justify-content-center mb-4">
                    <h4 id="heure-actuelle" style="color: #1A3C5E; font-weight: bold;"></h4>
                </div>

                <!-- Message de statut géolocalisation -->
                <div id="message-geo" class="alert" style="display:none;"></div>

                <!-- Message résultat pointage -->
                <?php if (isset($_GET['msg'])): ?>
                    <div class="alert alert-success text-center">
                        <?= htmlspecialchars($_GET['msg']) ?>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['erreur'])): ?>
                    <div class="alert alert-danger text-center">
                        <?= htmlspecialchars($_GET['erreur']) ?>
                    </div>
                <?php endif; ?><!-- Formulaire de pointage -->
                <form method="POST" 
                    action="../controllers/ArriveeController.php?action=pointer"
                    id="form-pointage">

                    <!-- Champs cachés — remplis par JavaScript -->
                    <input type="hidden" name="latitude"  id="latitude">
                    <input type="hidden" name="longitude" id="longitude">

                    <!-- Bouton pointage — désactivé par défaut -->
                    <div class="row justify-content-center mt-3">
                        <button type="submit"
                                id="btn-pointer"
                                class="btn btn-success btn-lg"
                                disabled>
                            <i class="fas fa-map-marker-alt"></i>
                            POINTER MA PRÉSENCE
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
    <script>
                    // ===== COORDONNÉES DE L'ENTREPRISE =====
        const LAT_ENTREPRISE = 5.469754;
        const LNG_ENTREPRISE = 10.416782;
        const PERIMETRE_MAX  = 8; // mètres

        // ===== AFFICHER L'HEURE EN TEMPS RÉEL =====
        function afficherHeure() {
            const now = new Date();
            const h   = String(now.getHours()).padStart(2, '0');
            const m   = String(now.getMinutes()).padStart(2, '0');
            const s   = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('heure-actuelle').innerText = h + ':' + m + ':' + s;
        }
        afficherHeure();
        setInterval(afficherHeure, 1000);

        // ===== CALCUL DE DISTANCE (formule de Haversine) =====
        function calculerDistance(lat1, lon1, lat2, lon2) {
            const R    = 6371000;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a    = Math.sin(dLat/2) * Math.sin(dLat/2) +
                        Math.cos(lat1 * Math.PI / 180) *
                        Math.cos(lat2 * Math.PI / 180) *
                        Math.sin(dLon/2) * Math.sin(dLon/2);
            const c    = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c;
        }

        // ===== RÉCUPÉRER LES ÉLÉMENTS HTML =====
        const msgGeo = document.getElementById('message-geo');
        const btnPtr = document.getElementById('btn-pointer');

        // ===== GÉOLOCALISATION =====
        if (navigator.geolocation) {
            navigator.geolocation.watchPosition(
                function(position) {
                    const latStagiaire = position.coords.latitude;
                    const lngStagiaire = position.coords.longitude;

                    const distance = calculerDistance(
                        latStagiaire, lngStagiaire,
                        LAT_ENTREPRISE, LNG_ENTREPRISE
                    );

                    // Remplir les champs cachés du formulaire
                    document.getElementById('latitude').value  = latStagiaire;
                    document.getElementById('longitude').value = lngStagiaire;

                    if (distance <= PERIMETRE_MAX) {
                        msgGeo.style.display = 'block';
                        msgGeo.className     = 'alert alert-success';
                        msgGeo.innerHTML     = '<i class="fas fa-check-circle"></i> Vous êtes dans le périmètre ('
                                            + Math.round(distance) + 'm). Vous pouvez pointer.';
                        btnPtr.disabled = false;
                    } else {
                        msgGeo.style.display = 'block';
                        msgGeo.className     = 'alert alert-danger';
                        msgGeo.innerHTML     = '<i class="fas fa-times-circle"></i> Vous êtes hors périmètre ('
                                            + Math.round(distance) + 'm de l\'entreprise).';
                        btnPtr.disabled = true;
                    }
                },
                function(erreur) {
                    msgGeo.style.display = 'block';
                    msgGeo.className     = 'alert alert-warning';
                    msgGeo.innerHTML     = '<i class="fas fa-exclamation-triangle"></i> Impossible de récupérer votre position. Activez la géolocalisation.';
                    btnPtr.disabled = true;
                },
                {
                    enableHighAccuracy: true,
                    maximumAge        : 0,
                    timeout           : 10000
                }
            );
        } else {
            msgGeo.style.display = 'block';
            msgGeo.className     = 'alert alert-danger';
            msgGeo.innerHTML     = 'Votre navigateur ne supporte pas la géolocalisation.';
        }
    </script>        
</body>
</html>
