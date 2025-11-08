<?php
  ob_start();
  session_start();
  ini_set('display_errors', 0);
  ini_set('display_startup_errors', 0);
  if(!isset($_SESSION['$adm'])){
      session_destroy();
      header("location:index.php");
  }
include("funciones.php");
$conn = Conectar();
$rut = $_SESSION['$rut'];
    if(!isset($_SESSION['$rut']))
      {
      session_destroy();
      header("location:index.php");
      }
$sql= "SELECT R.pbrider_rut, R.pbrider_nombres, R.pbrider_apellidos, R.pbrider_fnac, R.pbrider_mail, 
R.pbrider_direccion, C.pbcomuna_descripcion, RG.pbregion_descripcion, R.pbrider_telefono, 
R.pbrider_contacto_nombre_1, S.pbsangre_descripcion,
R.pbrider_contacto_telefono_1, R.pbrider_contacto_nombre_2, R.pbrider_contacto_telefono_2, 
R.pbrider_gruposanguineo, R.pbrider_alergia, R.pbrider_medicamento, 
R.pbrider_documento_rider, R.pbrider_documento_bike  
FROM PBRIDER R
INNER JOIN PBCOMUNA AS C ON R.pbrider_comuna_id = C.pbcomuna_id
INNER JOIN PBREGION AS RG ON C.pbregion_id = RG.pbregion_id 
INNER JOIN PBSANGRE AS S ON R.pbrider_gruposanguineo = S.pbsangre_id
WHERE pbrider_rut = '$rut'";
  $rs = mysqli_query($conn,$sql);
  if($row=mysqli_fetch_array($rs))
  {
    $pbrider_rut = $row['pbrider_rut'];
    $pbrider_nombres = $row['pbrider_nombres'];
    $pbrider_apellidos = $row['pbrider_apellidos'];
    $pbrider_telefono = $row['pbrider_telefono'];
    $pbrider_mail = $row['pbrider_mail'];
    $pbrider_direccion = $row['pbrider_direccion'];
    $pbrider_comuna = $row['pbcomuna_descripcion'];
    $pbrider_region = $row['pbregion_descripcion'];
    $pbrider_fnac = $row['pbrider_fnac'];
    $pbrider_sangre_descripcion = $row['pbsangre_descripcion'];
    $pbrider_gruposanguineo = $row['pbrider_gruposanguineo'];
    $pbrider_alergia = $row['pbrider_alergia'];
    $pbrider_medicamento = $row['pbrider_medicamento'];
    $pbrider_documento_rider = $row['pbrider_documento_rider'];
    $pbrider_documento_bike = $row['pbrider_documento_bike'];
    $pbrider_contacto_nombre_1 = $row['pbrider_contacto_nombre_1'];
    $pbrider_contacto_telefono_1 = $row['pbrider_contacto_telefono_1'];
    $pbrider_contacto_nombre_2 = $row['pbrider_contacto_nombre_2'];
    $pbrider_contacto_telefono_2 = $row['pbrider_contacto_telefono_2'];
  }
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
<BR>
<form id="form1" name="form1" method="post" action="">
    <div class="container-sm" align="center">    
        <div id="loginbox">
            <div class="card">
                <div class="card-header">
                    Datos de Riders - Mochils <?php echo"$rut"; ?>
                </div>     
                <div style="padding-top:10px" class="card-body" >
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      RUT
                    </span>
                    <input type="text" class="form-control" id="txtRut" name="txtRut" 
                    value="<?php echo"$pbrider_rut"; ?>" disabled>
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Nombres
                    </span>
                    <input type="text" class="form-control" id="txtNom" name="txtNom" 
                    value="<?php echo"$pbrider_nombres"; ?>" disabled>
                  </div>  
                
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Apellidos
                    </span>
                    <input type="text" class="form-control" id="txtApe" name="txtApe" 
                    value="<?php echo"$pbrider_apellidos"; ?>" disabled>
                  </div>

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Teléfono
                    </span>
                    <input type="text" class="form-control" id="txtTel" name="txtTel" 
                    value="<?php echo"$pbrider_telefono"; ?>" disabled>
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Email
                    </span>
                    <input type="text" class="form-control" id="txtMai" name="txtMai" 
                    value="<?php echo"$pbrider_mail"; ?>" disabled>
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Dirección
                    </span>
                    <input type="text" class="form-control" id="txtDir" name="txtDir" 
                    value="<?php echo"$pbrider_direccion"; ?>" disabled>
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Comuna
                    </span>
                    <input type="text" class="form-control" id="txtCom" name="txtCom" 
                    value="<?php echo"$pbrider_comuna"; ?>" disabled>
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Región
                    </span>
                    <input type="text" class="form-control" id="txtReg" name="txtReg" 
                    value="<?php echo"$pbrider_region"; ?>" disabled>
                  </div>                    

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      F.Nacimiento
                    </span>
                    <input type="text" class="form-control" id="txtFna" name="txtFna" 
                    value="<?php echo"$pbrider_fnac"; ?>" disabled>
                  </div>   

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Grupo Sanguineo
                    </span>
                    <input type="text" class="form-control" id="txtGru" name="txtGru" 
                    value="<?php echo"$pbrider_sangre_descripcion"; ?>" disabled>
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Alergias
                    </span>
                    <input type="text" class="form-control" id="txtAle" name="txtAle" 
                    value="<?php echo"$pbrider_alergia"; ?>" disabled>
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Medicamentos
                    </span>
                    <input type="text" class="form-control" id="txtMed" name="txtMed" 
                    value="<?php echo"$pbrider_medicamento"; ?>" disabled>
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Documentación al día Rider
                    </span>
                    <input type="text" class="form-control" id="txtRid" name="txtRid" 
                    value="<?php echo"$pbrider_documento_rider"; ?>" disabled>
                  </div>                   

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Documentación al día Bike
                    </span>
                    <input type="text" class="form-control" id="txtBik" name="txtBik" 
                    value="<?php echo"$pbrider_documento_bike"; ?>" disabled>
                  </div>                                     

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Nombre Primer Contacto
                    </span>
                    <input type="text" class="form-control" id="txtNc1" name="txtNc1" 
                    value="<?php echo"$pbrider_contacto_nombre_1"; ?>" disabled>
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Número Primer Contacto
                    </span>
                    <input type="text" class="form-control" id="txtTc1" name="txtTc1" 
                    value="<?php echo"$pbrider_contacto_telefono_1"; ?>" disabled>
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Nombre Segundo Contacto
                    </span>
                    <input type="text" class="form-control" id="txtNc2" name="txtNc2" 
                    value="<?php echo"$pbrider_contacto_nombre_2"; ?>" disabled>
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Número Segundo Contacto
                    </span>
                    <input type="text" class="form-control" id="txtTc2" name="txtTc2" 
                    value="<?php echo"$pbrider_contacto_telefono_2"; ?>" disabled>
                  </div>  

                <div style="margin-top:10px" class="form-group">
                  <!-- Button -->
                  <div class="col-sm-12 controls">
                    <a href="editarider.php"><button type="button" class="btn btn-success btn-block">Editar</button>
                  </a>
                  <a href="logout.php"><button type="button" class="btn btn-success btn-block">Cerrar Sesión</button>
                  </a>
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

