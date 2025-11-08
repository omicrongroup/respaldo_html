<?php
session_start();
#ini_set('display_errors', 0);
#ini_set('display_startup_errors', 0);
?>
<!DOCTYPE html>
<html>
<head>
<link rel="icon" type="image/png" href="images/favicon.png" />
<style type="text/css"></style>
<meta charset="utf-8"> 
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>... PROYECT BIKER'S ...</title>
<script src="css/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<link href="css/bootstrap/css/bootstrap.min.css" rel="stylesheet" > 
<link href="css/bootstrap/icons/bootstrap-icons.css" rel="stylesheet" > 
<!-- Mi estilo -->
    <link href="css/bootstrap/css/estilo03.css" rel="stylesheet" type="text/css">
</head>
<body>
    <div id=logo_top align="center">
        <br>
        <span class="logo_top"></span>
        <a href="http://192.168.1.80/PB/"><img src="images/PB_logo.png"></a>
    </div>  
    <br>
    <form method="POST">
    <div class="container-sm" align="center">    
        <div id="loginbox">
            <div class="card">
                <div class="card-header">
                    Inicio de sesión - Bienvenido
                </div>     
                <div style="padding-top:10px" class="card-body" >
                <div style="display:none" id="login-alert" class="alert alert-danger col-sm-12"></div>
                <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-circle"></i></span>
                    <input type="text" class="form-control" id="txtRut" name="txtRut" placeholder="Ingresa tu RUT">
                </div>  
                <!-- 
                <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="txtPwd" name="txtPwd" placeholder="Ingresa tu contraseña">
                </div>
                -->
                <div style="margin-top:10px" class="form-group">
                <!-- Button -->
                    <div class="col-sm-12 controls">
                        <button id="btnLogin" name="btnLogin" value="Login" class="btn btn-success btn-block">
                            Ingresar
                        </button>
                    </div>
                </div>
                </div>
            </div>                     
        </div>  
    </div>
    </form>
<!--
  <div id=logo_bottom align="center">
    <br>
    <span class="logo_bottom"></span>
    <a href="http://omicrongroup.ddns.net/PB/"><img src="images/PB_firma.png"></a>
  </div>
-->
<?php
    if($_POST['btnLogin']=="Login")
    {
        include("funciones.php");
        $conn = Conectar();
        $rut = $_POST['txtRut'];
        //$pwd = $_POST['txtPwd'];
        $sql = "SELECT pbrider_rut, pbrider_nombres, pbrider_apellidos, pbrider_admin FROM PBRIDER WHERE pbrider_rut='$rut'";
        $rs = mysqli_query($conn,$sql);
            if(mysqli_num_rows($rs)!=0){
                if($row=mysqli_fetch_array($rs))
                {
                    $_SESSION['$nom'] = $row['pbrider_nombres'];
                    $_SESSION['$ape'] = $row['pbrider_apellidos'];
                    $_SESSION['$rut'] = $row['pbrider_rut'];
                    $_SESSION['$adm'] = $row['pbrider_admin'];
                    switch ($_SESSION['$adm']) 
                    {
                        case '0':
                            echo "<script>alert('Bienvenido')</script>";
                            echo "<script text='text/javascript'>window.location='menurider.php'</script>";
                            break;
                        case '1':
                            echo "<script text='text/javascript'>window.location='rider.php'</script>";
                            break;   
                        default:
                            echo "<script>alert('Usuario inexistente.')</script>";
                            echo "<script text='text/javascript'>window.location='index.php'</script>";
                            break;
                    }
                }
            }
            else
            {
                echo "<script>alert('Usuario incorrecto.')</script>";
            }
    }
?>
  <?php
// At bottom:
require('footer.php');
 ?>
</body>
</html>
