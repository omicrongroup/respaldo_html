<?php
  ob_start();
  session_start();
  ini_set('display_errors', 0);
  ini_set('display_startup_errors', 0);
    error_reporting(E_ALL);
  if(!isset($_SESSION['$adm'])){
      session_destroy();
      header("location:index.php");
  }
include("funciones.php");
$conn = Conectar();
if(!isset($_SESSION['$rut']))
  {
  session_destroy();
  header("location:index.php");
  }
if(($_SESSION['$adm']<>0))
  {
  session_destroy();
  header("location:index.php");
  }
?>
<!DOCTYPE html>
<html lang="es">
<head>
<link rel="icon" type="image/png" href="images/favicon.png" />
<style type="text/css"></style>
<meta charset="utf-8"> 
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1">
  <title>... PROYECT BIKER'S ...</title>
<script src="css/bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
<link href="css/bootstrap/css/bootstrap.min.css" rel="stylesheet" > 

<link href="css/bootstrap/icons/bootstrap-icons.css" rel="stylesheet" > 

<!-- Mi estilo -->
<link href="css/bootstrap/css/estilo03.css" rel="stylesheet" type="text/css">

</head>
<body>
<form id="form1" name="form1" method="post" action="">
<div id=logo_top align="center">
  <br>
  <span class="logo_top"></span>
  <a href="http://192.168.1.80/PB/"><img src="images/PB_logo.png"></a>
</div> 
<BR>
    <div class="container-sm" align="center">    
        <div id="loginbox">
            <div class="card">
                <div class="card-header">
                    Listado de Riders - Mochilas
                </div>     
                <div style="padding-top:10px" class="card-body" >
                    <table class="table">
                        <thead>
                            <tr>
                                <th scope="col">Nombres</th>
                                <th scope="col">Apellidos</th>
                                <th scope="col">Editar</th>
                                <th scope="col">Ficha</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                        $sql= 'SELECT pbrider_rut, pbrider_nombres, pbrider_apellidos FROM PBRIDER ORDER BY 2,3';
                        $rs = mysqli_query($conn,$sql);   
                          while($row=mysqli_fetch_array($rs))
                          {
                            $pbrider_rut = $row["pbrider_rut"];
                            $pbrider_nombres = $row["pbrider_nombres"];
                            $pbrider_apellidos = $row["pbrider_apellidos"];
                        ?>
                        <tr>
                            <td><?php echo"$pbrider_nombres"; ?></td>
                            <td><?php echo"$pbrider_apellidos"; ?></td>
                            <td>
                                <a href="editarider1.php?id_rider=<?php echo"$pbrider_rut"; ?>">
                                    <button type="button" class="btn btn-success btn-block btn-sm">Editar</button> 
                                </a>
                            </td>
                            <td>
                                <a href="ficharider.php?id_rider=<?php echo"$pbrider_rut"; ?>">
                                    <button type="button" class="btn btn-success btn-block btn-sm">Ficha </button> 
                                </a>                                
                            </td>                            
                        </tr>
                        <?php } ?>
                        </tbody>
                    </table>
                <div style="margin-top:10px" class="form-group">
                  <!-- Button -->
                  <div class="col-sm-12 controls">
                    <a href="logout.php"><button type="button" class="btn btn-success btn-block">Cerrar Sesión</button></a>
                  </div>
                </div>                      
                </div>
            </div>    
        </div>
        <BR>
    </div>
<BR>
</form>
</body>
</html>
