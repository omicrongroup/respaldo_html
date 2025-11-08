<?php
  ini_set('display_errors', 0);
  ini_set('display_startup_errors', 0);
$id_rider = $_GET['id_rider'];  
include("funciones.php");
$conn = Conectar();
    $sql= "SELECT R.pbrider_rut, R.pbrider_nombres, R.pbrider_apellidos, R.pbrider_fnac, 
            R.pbrider_contacto_nombre_1, S.pbsangre_id, S.pbsangre_descripcion, 
            R.pbrider_contacto_telefono_1, R.pbrider_contacto_nombre_2, 
            R.pbrider_contacto_telefono_2, R.pbrider_gruposanguineo, 
            R.pbrider_alergia, R.pbrider_medicamento
            FROM PBRIDER R
            INNER JOIN PBSANGRE AS S ON R.pbrider_gruposanguineo = S.pbsangre_id
            WHERE pbrider_rut = '$id_rider'";
    $rs = mysqli_query($conn,$sql);
    if($row=mysqli_fetch_array($rs))
    {
      $pbrider_rut = $row['pbrider_rut'];
      $pbrider_nombres = $row['pbrider_nombres'];
      $pbrider_apellidos = $row['pbrider_apellidos'];
      $pbrider_fnac = $row['pbrider_fnac'];
      $pbrider_sangre_descripcion = $row['pbsangre_descripcion'];
      $pbrider_alergia = $row['pbrider_alergia'];
      $pbrider_medicamento = $row['pbrider_medicamento'];
      $pbrider_contacto_nombre_1 = $row['pbrider_contacto_nombre_1'];
      $pbrider_contacto_telefono_1 = $row['pbrider_contacto_telefono_1'];
      $pbrider_contacto_nombre_2 = $row['pbrider_contacto_nombre_2'];
      $pbrider_contacto_telefono_2 = $row['pbrider_contacto_telefono_2'];
    }
    else
    {
      echo "<script> alert('NO EXISTE USUARIO')</script>";
      echo "<script text='text/javascript'>window.location='index.php'</script>";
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
                <div class="basic-card">
                    Ficha de Emergencias.
                </div>     
               
                <div class="card-header">
                    <?php echo"$pbrider_nombres $pbrider_apellidos"; ?>
                </div>                       
                <div style="padding-top:10px" class="card-body" >
                    <table class="table">
                        <tbody>
                        <tr rowspan="2">
                            <td>Fecha de Nacimiento</td>
                                <?php
                                $age = date_diff(date_create($pbrider_fnac), date_create('now'))->y;
                                $newFnac = date("d/m/Y", strtotime($pbrider_fnac));
                                ?>
                            <td><?php echo $newFnac; echo " <br> "; echo$age?> años</td>
                        </tr>
                        <tr>
                            <td>Nombre Contacto Emergencia 1</td>
                            <td><?php echo"$pbrider_contacto_nombre_1"; ?></td>
                        </tr>   
                        <tr>
                            <td>Teléfono Contacto Emergencia 1</td>
                            <td><?php echo"$pbrider_contacto_telefono_1"; ?></td>
                        </tr>       
                        <tr>
                            <td>Nombre Contacto Emergencia 2</td>
                            <td><?php echo"$pbrider_contacto_nombre_2"; ?></td>
                        </tr>   
                        <tr>
                            <td>Teléfono Contacto Emergencia 2</td>
                            <td><?php echo"$pbrider_contacto_telefono_2"; ?></td>
                        </tr>       
                        <tr>
                            <td>Grupo Sanguineo</td>
                            <td><?php echo"$pbrider_sangre_descripcion"; ?></td>
                        </tr>    
                        <tr>
                            <td>Soy alérgico a</td>
                            <td><?php echo"$pbrider_alergia"; ?></td>
                        </tr>                             
                        <tr>
                            <td>Medicamentos que tomo</td>
                            <td><?php echo"$pbrider_medicamento"; ?></td>
                        </tr>                              
                        </tbody>
                    </table>
                    
                </div>
            </div>    
        </div>
        <BR>
    </div>
<BR>
</form>
</body>
</html>
