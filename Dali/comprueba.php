<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', '1');
$Usuario = $_POST['Usuario'];
$Contrasena = $_POST['Contrasena'];
$Direccion = $_POST['Direccion'];
require_once('Connections/dali.php');
$sql="SELECT * FROM TUsuarios WHERE Usuario = '$Usuario' AND Contrasena = '$Contrasena'";
$result=mysqli_query($conn,$sql);
if(mysqli_num_rows($result)==0)
    {
        ?>
        <body bgcolor="#000000" onLoad="MM_preloadImages('Imagenes/Htmls/Volver_r1_c2_f2.gif')">
        <div align='center'>
            <span class='Estilos1'>Error al iniciar la sesión - Usuario o Contraseña Incorrectos </span>
            <BR>
            <link href="css/Estilos1.css" rel="stylesheet" type="text/css">
            <a href="javascript:history.back();" 
               onMouseOut="MM_swapImgRestore()" 
               onMouseOver="MM_swapImage('Image4','','Imagenes/Htmls/Volver_r1_c2_f2.gif',1)"> 
            <img src="Imagenes/Htmls/Volver_r1_c2.gif" name="Image4" width="135" height="36" border="0">
            </a>
        </div>
        <?php
    }
    else
    { 
        $array=mysqli_fetch_array($result); 
        if($array["Contrasena"]==($Contrasena))
        {
            $_SESSION["Usuario"]=$Usuario; 
            $_SESSION["Contrasena"]=$Contrasena; 
            $_SESSION["Nivel"]=$array["Nivel"];
            $_SESSION["Nombre"]=$array["Nombre"];
            $_SESSION["Apellido"]=$array["Apellido"];
            header("location:$Direccion");
            ?>
            <body bgcolor="#000000" onLoad="MM_preloadImages('Imagenes/Htmls/Volver_r1_c2_f2.gif')">
            <?php
        }
        else
        { 
            echo "Password o Usuario incorrecto!"; 
        } /* Cerramos este ultimo else */ 
    } /* Cerramos el else que corresponde a la comprobaci�n de que el login existe */ 
?>