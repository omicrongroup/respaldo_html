<?php
  ob_start();
  session_start();
  ini_set('display_errors', 0);
  ini_set('display_startup_errors', 0);
  if(!isset($_SESSION['$adm'])){
      session_destroy();
      header("location:index.php");
  }
$id_rider = $_GET['id_rider'];
include("funciones.php");
$conn = Conectar();
    if(($_SESSION['$adm']<>0))
      {
      session_destroy();
      header("location:index.php");
      }
    $sql= "SELECT R.pbrider_rut, R.pbrider_nombres, R.pbrider_apellidos, R.pbrider_fnac, R.pbrider_mail, 
            R.pbrider_direccion, C.pbcomuna_descripcion, RG.pbregion_descripcion, R.pbrider_telefono, 
            R.pbrider_contacto_nombre_1, R.pbrider_comuna_id, RG.pbregion_id, S.pbsangre_id, 
            S.pbsangre_descripcion, R.pbrider_contacto_telefono_1, R.pbrider_contacto_nombre_2, 
            R.pbrider_contacto_telefono_2, R.pbrider_gruposanguineo, R.pbrider_alergia, R.pbrider_medicamento, 
            R.pbrider_documento_rider, R.pbrider_documento_bike  
            FROM PBRIDER R
            INNER JOIN PBCOMUNA AS C ON R.pbrider_comuna_id = C.pbcomuna_id
            INNER JOIN PBREGION AS RG ON C.pbregion_id = RG.pbregion_id 
            INNER JOIN PBSANGRE AS S ON R.pbrider_gruposanguineo = S.pbsangre_id
            WHERE pbrider_rut = '$id_rider'";
    $rs = mysqli_query($conn,$sql);
    if($row=mysqli_fetch_array($rs))
    {
      $pbrider_rut = $row['pbrider_rut'];
      $pbrider_nombres = $row['pbrider_nombres'];
      $pbrider_apellidos = $row['pbrider_apellidos'];
      $pbrider_telefono = $row['pbrider_telefono'];
      $pbrider_mail = $row['pbrider_mail'];
      $pbrider_direccion = $row['pbrider_direccion'];
      $pbrider_comuna_id = $row['pbrider_comuna_id'];
      $pbrider_comuna = $row['pbcomuna_descripcion'];
      $pbrider_region_id = $row['pbregion_id'];
      $pbrider_region = $row['pbregion_descripcion'];
      $pbrider_fnac = $row['pbrider_fnac'];
      $pbrider_sangre_descripcion = $row['pbsangre_descripcion'];
      $pbrider_sangre_id = $row['pbsangre_id'];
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
    else
    {
      //echo $id_rider;
      echo" $id_rider<script> alert('NO EXISTE USUARIO')</script>";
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
                    Datos de Riders - Mochilas <?php echo $id_rider; ?>
                </div>     
                <div style="padding-top:10px" class="card-body" >
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text" placeholder="Ingresa tu Rut">
                      RUT
                    </span>
                    <input type="text" class="form-control" id="txtRut" name="txtRut" 
                      value="<?php echo"$pbrider_rut";?>">
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Nombres
                    </span>
                    <input type="text" class="form-control" id="txtNom" name="txtNom" 
                    value="<?php echo"$pbrider_nombres";?>" placeholder="Ingresa tus Nombres">
                  </div>  
                
                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Apellidos
                    </span>
                    <input type="text" class="form-control" id="txtApe" name="txtApe" 
                    value="<?php echo"$pbrider_apellidos";?>" placeholder="Ingresa tus Apellidos" >
                  </div>

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Teléfono
                    </span>
                    <input type="text" class="form-control" id="txtTel" name="txtTel" 
                    value="<?php echo"$pbrider_telefono";?>" placeholder="Ingresa tu Teléfono 912345678" >
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Email
                    </span>
                    <input type="text" class="form-control" id="txtMai" name="txtMai" 
                    value="<?php echo"$pbrider_mail";?>" placeholder="Ingresa tu Correo Electrónico" >
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Dirección
                    </span>
                    <input type="text" class="form-control" id="txtDir" name="txtDir" 
                    value="<?php echo"$pbrider_direccion";?>" placeholder="Ingresa tus Dirección" >
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Región
                    </span>
                    <select name="txtReg" id="txtReg" class="form-control">
                    <option disabled selected>Selecciona tu Región  </option>
                    <option value="<?php echo $pbrider_region_id;?>"selected><?php echo $pbrider_region;?></option>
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
                    <span class="input-group-text">
                      Comuna
                    </span>
                    <select name="txtCom" id="txtCom" class="form-control">
                    <option disabled selected>Selecciona tu Comuna</option>
                    <option value="<?php echo $pbrider_comuna_id;?>" selected><?php echo $pbrider_comuna; ?></option>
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
                    value="<?php echo"$pbrider_fnac"; ?>" >
                  </div>   

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Grupo Sanguineo
                    </span>
                    <select name="txtGru" id="txtGru" class="form-control">
                    <option value="<?php echo $pbrider_gruposanguineo;?>" selected><?php echo $pbrider_sangre_descripcion; ?></option>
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
                    <span class="input-group-text">
                      Alergias
                    </span>
                    <input type="text" class="form-control" id="txtAle" name="txtAle" 
                    value="<?php echo"$pbrider_alergia"; ?>" placeholder="Indica si eres Alérgico a algo (Alimentos-Medicinas)." >
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Medicamentos
                    </span>
                    <input type="text" class="form-control" id="txtMed" name="txtMed" 
                    value="<?php echo"$pbrider_medicamento"; ?>" placeholder="Ingresa si consumes algún medicamento constantemente.">
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Documentación al día Rider
                    </span>
                    <input type="text" class="form-control" id="txtRid" name="txtRid" 
                    value="<?php echo"$pbrider_documento_rider"; ?>" placeholder="Tienes tu documentación al día SI-NO">
                  </div>                   

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Documentación al día Bike
                    </span>
                    <input type="text" class="form-control" id="txtBik" name="txtBik" 
                    value="<?php echo"$pbrider_documento_bike"; ?>" placeholder="Tienes la documentación de tu moto al día SI-NO">
                  </div>                                     

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Nombre Primer Contacto
                    </span>
                    <input type="text" class="form-control" id="txtNc1" name="txtNc1" 
                    value="<?php echo"$pbrider_contacto_nombre_1"; ?>" placeholder="Indica Nombre y Apellidos de tu primer contacto">
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Número Primer Contacto
                    </span>
                    <input type="text" class="form-control" id="txtTc1" name="txtTc1" 
                    value="<?php echo"$pbrider_contacto_telefono_1"; ?>" placeholder="Indica Número Telefónico de tu primer contacto">
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Nombre Segundo Contacto
                    </span>
                    <input type="text" class="form-control" id="txtNc2" name="txtNc2" 
                    value="<?php echo"$pbrider_contacto_nombre_2"; ?>" placeholder="Indica Nombre y Apellidos de tu segundo contacto" >
                  </div>  

                  <div style="margin-bottom: 10px" class="input-group">
                    <span class="input-group-text">
                      Número Segundo Contacto
                    </span>
                    <input type="text" class="form-control" id="txtTc2" name="txtTc2" 
                    value="<?php echo"$pbrider_contacto_telefono_2"; ?>" placeholder="Indica Número Telefónico de tu segundo contacto">
                  </div>  

                <div style="margin-top:10px" class="form-group">
                  <!-- Button -->
                  <div class="col-sm-12 controls">
                
                     <button id="btnActualizar" name="btnActualizar" value="Actualizar" class="btn btn-success btn-block">Actualizar</button>
                    <a href="menurider.php"><button type="button" class="btn btn-success btn-block">Volver</button></a>
                    <a href="logout.php"><button type="button" class="btn btn-success btn-block">Cerrar Sesión</button></a>
                  </div>
                </div>
            </div>
        </div>                     
    </div>  
        <BR>
</div>
<?php
if($_POST['btnActualizar']=="Actualizar")
{ 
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


  $sql = "UPDATE PBRIDER SET pbrider_nombres='$pbrider_nombres',
  pbrider_apellidos='$pbrider_apellidos',
  pbrider_telefono='$pbrider_telefono',
  pbrider_mail='$pbrider_mail',
  pbrider_direccion = '$pbrider_direccion',
  pbrider_comuna_id = '$pbrider_comuna_id',
  pbrider_fnac = '$pbrider_fnac',
  pbrider_gruposanguineo = '$pbrider_gruposanguineo',
  pbrider_alergia = '$pbrider_alergia',
  pbrider_medicamento = '$pbrider_medicamento',
  pbrider_documento_rider = '$pbrider_documento_rider',
  pbrider_documento_bike = '$pbrider_documento_bike',
  pbrider_contacto_nombre_1 = '$pbrider_contacto_nombre_1',
  pbrider_contacto_telefono_1 = '$pbrider_contacto_telefono_1',
  pbrider_contacto_nombre_2 = '$pbrider_contacto_nombre_2',
  pbrider_contacto_telefono_2 = '$pbrider_contacto_telefono_2'
  where pbrider_rut='$id_rider'";
  //echo $sql;
  mysqli_query($conn,$sql);
  header('Location: menurider.php');
} 
?>
    </form>
<BR>
</body>
</html>
