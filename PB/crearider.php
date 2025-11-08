<?php
ob_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include("funciones.php");
$conn = Conectar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<link rel="icon" type="image/png" href="images/favicon.png" />
<style type="text/css"></style>
<meta charset="utf-8"> 
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title> PROYECTOS BIKER'S ...</title>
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
<BR>
<form id="form1" name="form1" method="post">
    <div class="container-sm" align="center">    
        <div id="loginbox">
            <div class="card">
                <div class="card-header">
                    Datos de Riders - Mochilas
                </div>     
                <div style="padding-top:10px" class="card-body" >
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">RUT</span>
                    <input type="text" class="form-control" id="txtRut" name="txtRut" 
                      placeholder="Ingresa tu RUT (12345678-9)" >
                  </div>  
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">Nombres</span>
                    <input type="text" class="form-control" id="txtNom" name="txtNom" 
                     placeholder="Ingresa tus Nombres">
                  </div>  
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">Apellidos</span>
                    <input type="text" class="form-control" id="txtApe" name="txtApe" 
                     placeholder="Ingresa tus Apellidos" >
                  </div>
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">Teléfono</span>
                    <input type="text" class="form-control" id="txtTel" name="txtTel" 
                     placeholder="Ingresa tu Teléfono 912345678" >
                  </div>  
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">Email</span>
                    <input type="text" class="form-control" id="txtMai" name="txtMai" 
                     placeholder="Ingresa tu Correo Electrónico" >
                  </div>  
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">Dirección</span>
                    <input type="text" class="form-control" id="txtDir" name="txtDir" 
                     placeholder="Ingresa tu Dirección" >
                  </div>  
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">Región</span>
                    <select name="txtReg" id="txtReg" class="form-control">
                    <option disabled selected>Selecciona tu Región </option>
                    <?php
                      $sql2="SELECT pbregion_id, pbregion_descripcion FROM PBREGION";
                        $resp='';
                        $rs2=mysqli_query($conn,$sql2);
                        while($row2 = mysqli_fetch_array($rs2))
                        {
                          $resp="<option value='".$row2['pbregion_id']."'>".$row2['pbregion_descripcion']."</option>";
                          echo $resp;
                        }
                    ?>
                    </select>
                  </div>
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">Comuna</span>
                    <select name="txtCom" id="txtCom" class="form-control">
                        <option disabled selected>Selecciona tu Comuna</option>
                        <?php
                          $sql3 = "SELECT pbcomuna_id, pbcomuna_descripcion, pbregion_id FROM PBCOMUNA ORDER BY pbcomuna_descripcion";
                          try{
                          $resp2 = '';
                          $rs3 = mysqli_query($conn,$sql3);
                          while($row3 = mysqli_fetch_array($rs3)){
                          $resp2 = 
                            "<option value='".$row3['pbcomuna_id']."'> ".utf8_encode($row3['pbcomuna_descripcion'])."</option>";
                            echo $resp2;
                          }
                          #return $resp2;
                          }catch(PDOException $e){
                          }
                          ?>
                    </select>
                  </div>  
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      F.Nacimiento
                    </span>
                    <input type="date" class="form-control" id="txtFna" name="txtFna" 
                   palceholeder="Ingresa tu Fecha de Nacimiento" >
                  </div>   
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">Grupo Sanguineo</span>
                    <select name="txtGru" id="txtGru" class="form-control">
                    <option disabled selected>Selecciona tu Grupo Sanguineo </option>
                    <?php
                      $sql4 = "SELECT pbsangre_id, pbsangre_descripcion FROM PBSANGRE";
                      try{
                      $resp4 = '';
                      $rs4 = mysqli_query($conn,$sql4);
                                            while($row4 = mysqli_fetch_array($rs4)){
                        $resp4 = 
                        "<option value='".$row4['pbsangre_id']."'> ".utf8_encode($row4['pbsangre_descripcion'])."</option>";
                        echo $resp4;
                      }
                      #return $resp2;
                      }catch(PDOException $e){

                      }
                      ?>
                  </select>
                  </div>  
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">Alergias</span>
                    <input type="text" class="form-control" id="txtAle" name="txtAle" 
                           placeholder="Indica si eres Alérgico a algo (Alimentos-Medicinas)." >
                  </div>  
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">Medicamentos</span>
                    <input type="text" class="form-control" id="txtMed" name="txtMed" 
                           placeholder="Ingresa si consumes algún medicamento constantemente.">
                  </div>  
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">Documentación al día Rider</span>
                    <input type="text" class="form-control" id="txtRid" name="txtRid" 
                           placeholder="Tienes tu documentación al día SI-NO.">
                  </div>                   
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">Documentación al día Bike</span>
                    <input type="text" class="form-control" id="txtBik" name="txtBik" 
                           placeholder="Tienes la documentación de tu moto al día SI-NO.">
                  </div>                                     
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">Nombre Primer Contacto</span>
                    <input type="text" class="form-control" id="txtNc1" name="txtNc1" 
                           placeholder="Indica Nombre y Apellidos de tu primer contacto.">
                  </div>  
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">Número Primer Contacto</span>
                    <input type="text" class="form-control" id="txtTc1" name="txtTc1" 
                           placeholder="Indica Número Telefónico de tu primer contacto.">
                  </div>  
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">Nombre Segundo Contacto</span>
                    <input type="text" class="form-control" id="txtNc2" name="txtNc2" 
                           placeholder="Indica Nombre y Apellidos de tu segundo contacto." >
                  </div>  
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">Número Segundo Contacto</span>
                    <input type="text" class="form-control" id="txtTc2" name="txtTc2" 
                           placeholder="Indica Número Telefónico de tu segundo contacto.">
                  </div>  
                <div style="margin-top:10px" class="form-group">
                  <!-- Button -->
                  <div class="col-sm-12 controls">
                    <button id="btnCrear" name="btnCrear" value="Crear" class="btn btn-success btn-block">Crear</button>

                  </div>
                </div>
            </div>
        </div>                     
    </div>  
</div>
    <?php

if($_POST['btnCrear']=="Crear")
{ 
    $pbrider_rut = $_POST['txtRut'];
    $pbrider_nombres = $_POST['txtNom'];
    $pbrider_apellidos = $_POST['txtApe'];
    $pbrider_telefono = $_POST['txtTel'];
    $pbrider_mail = $_POST['txtMai'];
    $pbrider_direccion = $_POST['txtDir'];
    $pbrider_comuna_id = $_POST['txtCom'];
    $pbrider_fnac = $_POST['txtFna'];
    $pbrider_gruposanguineo = $_POST['txtGru'];
    $pbrider_alergia = $_POST['txtAle'];
    $pbrider_medicamento = $_POST['txtMed'];
    $pbrider_documento_rider = $_POST['txtRid'];
    $pbrider_documento_bike = $_POST['txtBik'];
    $pbrider_contacto_nombre_1 = $_POST['txtNc1'];
    $pbrider_contacto_telefono_1 = $_POST['txtTc1'];
    $pbrider_contacto_nombre_2 = $_POST['txtNc2'];
    $pbrider_contacto_telefono_2 = $_POST['txtTc2'];


  $sql = "INSERT INTO PBRIDER 
  (pbrider_rut, pbrider_nombres, pbrider_apellidos, pbrider_telefono, pbrider_mail, pbrider_direccion, pbrider_comuna_id, pbrider_fnac, pbrider_gruposanguineo, pbrider_alergia, pbrider_medicamento,  pbrider_documento_rider, pbrider_documento_bike, pbrider_contacto_nombre_1, pbrider_contacto_telefono_1,  pbrider_contacto_nombre_2, pbrider_contacto_telefono_2, pbrider_admin)
  VALUES ('$pbrider_rut', '$pbrider_nombres','$pbrider_apellidos', $pbrider_telefono,'$pbrider_mail', 
    '$pbrider_direccion', $pbrider_comuna_id, '$pbrider_fnac', $pbrider_gruposanguineo, '$pbrider_alergia',
    '$pbrider_medicamento', '$pbrider_documento_rider', '$pbrider_documento_bike', '$pbrider_contacto_nombre_1', $pbrider_contacto_telefono_1, '$pbrider_contacto_nombre_2', '$pbrider_contacto_telefono_2',1)";
  
   echo $sql;
   
  //mysqli_query($conn,$sql);
  //echo "<script>alert('Bienvenido, Se ingresaron tus datos.')</script>";
  //echo "<script text='text/javascript'>window.location='index.php'</script>";
}  
?>
    </form>
</body>
</html>
