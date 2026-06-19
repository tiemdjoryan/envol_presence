<?php
 
  if(isset($_SESSION['role'])){ 
        switch($_SESSION['role']) {
                        case 'stagiaire':
                            header('location: dashboard stagiaire.php');
                            exit();
                        case 'formateur':
                            header('location: dashboard formateur.php');
                            exit();
                        case 'administrateur':
                            header('location: dashboard admin.php');
                            exit();
                        case 'secretaire':
                            header('location: dashboard secrétaire.php');
                            exit();
                }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
    <link rel="stylesheet" href="../../projet bootstrap/vendor/css/bootstrap.min.css">
    <link rel="stylesheet" href="../../projet bootstrap/vendor/fonts/css/all.min.css">
    <script src="../../projet bootstrap/vendor/jquery-ui-1.12.1/external/jquery/jquery.js"></script>
    <script src="../../projet bootstrap/vendor/js/jquery-ui.min.js"></script>
    <script src="../../projet bootstrap/vendor/js/bootstrap.min.js"></script>

    <style>
        .bordure{
            border-radius:20px;
        }
    </style>
</head>
<body style="background-image: linear-gradient(130deg,rgb(8, 38, 147),rgb(50, 50, 50));">
    <div class="container-fluid">
       
       <div class="row  mt-4  py-5">
        <div class="col-md-7" style="font-size: 80px; color:white; font-family:'Times New Roman', Times, serif;">
            <span style="font-size: 100px;">
                BIENVENUE <br>
                SUR LE SITE <br>
            </span>
            <span style="font-family:'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif ;font-size: 90px; color:red;">ENVOL PRESENCE</span>
            
        </div>
        <div class="col-md-4 m-4 bg-light shadow py-5 mb-4  bordure" style="background-color: white;">
            
            <?php if(isset($erreur)): ?>
                <div class="text-danger">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <?= htmlspecialchars($erreur)?>
                </div>
            <?php endif; ?> 
            <div class="row mb-4 mx-2 justify-content-center " >
                
                <h4 class=" my-2 " style="font-size: 30px;">CONNECTEZ-VOUS</h4>
            </div>
            <form action="../controllers/vérificationController.php" method="POST">
                <div class="row my-3">
                   <div class="col-md-3"> <label for="" class="pl-3 font-weight-bold ">Login:</label></div>
                   <div class="col-md-9"> <input type="email" id="loginemail" name="email" class="form-control " placeholder="Enter Email"></div>
                </div>
                <div class="row my-5">
                    <div class="col-md-3"><label for="" class="pl-2 font-weight-bold">Password:</label></div>
                    <div class="col-md-9"><input type="password" id="loginpassword" name="mot_de_passe" class="form-control " placeholder="Enter password"></div>
                </div>
                <div class="row mt-5 text-center">
                    <div class="col-md-2"></div>
                    <div class="col-md-8 mt-2">
                        
                        <button class="btn btn-primary text-light px-3" id="btnconnect" type="submit">Connect</button>
                    </div>
                </div>
            </form>
        </div>
       </div>
    </div>

    <script>
        $(document).ready(function(){
             $("#btncancel").click(function(){
                $('#loginemail').val('');
                $('#loginpassword').val('');
            });
        });
    </script>
</body>
</html>